<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\OrderStatusChanged;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Delivery;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use App\Models\PaymentTransaction;
use App\Models\Inventory;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\URL;
use Illuminate\Validation\ValidationException;
use Throwable;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $statuses = [
            'awaiting_shipping_fee',
            'awaiting_customer_confirmation',
            'pending', 'confirmed', 'processing',
            'shipped', 'delivered', 'cancelled',
        ];

        $paymentStatuses = [
            'pending', 'partially_paid', 'paid',
            'failed', 'refunded', 'partially_refunded',
        ];

        $query = Order::query()->withCount('items');

        if ($request->filled('search')) {
            $search = trim($request->input('search'));

            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhere('customer_phone', 'like', "%{$search}%")
                    ->orWhere('customer_email', 'like', "%{$search}%");
            });
        }

        if (in_array($request->input('status'), $statuses, true)) {
            $query->where('status', $request->input('status'));
        }

        if (in_array($request->input('payment_status'), $paymentStatuses, true)) {
            $query->where('payment_status', $request->input('payment_status'));
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->input('date_from'));
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->input('date_to'));
        }

        $orders = $query
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $stats = [
            'total' => Order::count(),
            'awaiting_shipping_fee' => Order::where('status', 'awaiting_shipping_fee')->count(),
            'awaiting_customer_confirmation' => Order::where('status', 'awaiting_customer_confirmation')->count(),
            'pending' => Order::where('status', 'pending')->count(),
            'processing' => Order::whereIn('status', ['confirmed', 'processing'])->count(),
            'delivered' => Order::where('status', 'delivered')->count(),
        ];

        return view('admin.orders.index', compact(
            'orders',
            'stats',
            'statuses',
            'paymentStatuses'
        ));
    }

    public function downloadPdf(int $order)
    {
        $order = Order::query()
            ->with([
                'user',
                'warehouse',
                'items.product',
                'payments.transactions',
                'deliveries',
                'statusHistories.changedBy',
            ])
            ->findOrFail($order);

        $pdf = Pdf::loadView('admin.orders.pdf', compact('order'))
            ->setPaper('a4', 'portrait');

        $safeNumber = preg_replace('/[^A-Za-z0-9_-]/', '-', $order->order_number);

        return $pdf->download('commande-' . $safeNumber . '.pdf');
    }

    public function show(int $order)
    {
        $order = Order::query()
            ->with([
                'user',
                'warehouse',
                'items.product',
                'payments.transactions',
                'deliveries',
                'statusHistories.changedBy',
            ])
            ->findOrFail($order);

        $shippingQuoteUrl = null;
        $whatsappUrl = null;

        if ($order->status === 'awaiting_customer_confirmation') {
            $shippingQuoteUrl = url(URL::temporarySignedRoute(
                'store.checkout.quote',
                now()->addHours(72),
                ['orderNumber' => $order->order_number],
                false
            ));

            $phone = preg_replace('/\\D+/', '', $order->customer_phone);

            if ($phone && !str_starts_with($phone, '224')) {
                $phone = '224' . ltrim($phone, '0');
            }

            if ($phone) {
                $message = "Bonjour {$order->customer_name},\\n\\n"
                    . "Votre proposition de livraison HAIDARAELECTRO est prête.\\n"
                    . "Commande : {$order->order_number}\\n"
                    . "Destination : {$order->shipping_city}\\n"
                    . "Sous-total : " . number_format($order->items_subtotal - $order->discount_total, 0, ',', ' ') . " GNF\\n"
                    . "Frais de livraison : " . number_format($order->shipping_fee, 0, ',', ' ') . " GNF\\n"
                    . "Total à payer à la livraison : " . number_format($order->grand_total, 0, ',', ' ') . " GNF\\n\\n"
                    . "Pour accepter ou refuser cette proposition, veuillez ouvrir ce lien sécurisé :\\n"
                    . $shippingQuoteUrl . "\\n\\n"
                    . "Ce lien est valable pendant 72 heures. Merci pour votre confiance.";

                $whatsappUrl = 'https://wa.me/' . $phone . '?text=' . rawurlencode($message);
            }
        }

        return view('admin.orders.show', compact(
            'order',
            'shippingQuoteUrl',
            'whatsappUrl'
        ));
    }

    /**
     * Définir les frais de livraison et envoyer la commande au client pour accord.
     */
    public function setShippingFee(Request $request, int $order)
    {
        $validated = $request->validate([
            'shipping_fee' => ['required', 'integer', 'min:0', 'max:2000000000'],
        ]);

        DB::transaction(function () use ($order, $validated) {
            $lockedOrder = Order::query()
                ->whereKey($order)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedOrder->status !== 'awaiting_shipping_fee') {
                throw ValidationException::withMessages([
                    'shipping_fee' => 'Cette commande n’est plus en attente de calcul des frais de livraison.',
                ]);
            }

            $delivery = Delivery::query()
                ->where('order_id', $lockedOrder->id)
                ->lockForUpdate()
                ->first();

            if (!$delivery) {
                throw ValidationException::withMessages([
                    'delivery' => 'Aucune livraison associée à cette commande.',
                ]);
            }

            $previousStatus = $lockedOrder->status;
            $shippingFee = (int) $validated['shipping_fee'];

            $lockedOrder->shipping_fee = $shippingFee;
            $lockedOrder->grand_total = max(
                0,
                $lockedOrder->items_subtotal
                + $shippingFee
                - $lockedOrder->discount_total
            );
            $lockedOrder->status = 'awaiting_customer_confirmation';
            $lockedOrder->save();

            $delivery->delivery_fee = $shippingFee;
            $delivery->save();

            OrderStatusHistory::create([
                'order_id' => $lockedOrder->id,
                'changed_by' => Auth::id(),
                'from_status' => $previousStatus,
                'to_status' => 'awaiting_customer_confirmation',
                'notes' => 'Frais de livraison fixés à '
                    . number_format($shippingFee, 0, ',', ' ')
                    . ' GNF. En attente de l’accord du client.',
            ]);
        });

        return redirect()
            ->route('admin.orders.show', $order)
            ->with('success', 'Les frais de livraison ont été enregistrés. La commande attend maintenant l’accord du client.');
    }

    public function confirm(Request $request, int $order)
    {
        return $this->transition($request, $order, 'confirmed');
    }

    public function prepare(Request $request, int $order)
    {
        return $this->transition($request, $order, 'processing');
    }

    public function ship(Request $request, int $order)
    {
        return $this->transition($request, $order, 'shipped');
    }

    public function deliver(Request $request, int $order)
    {
        return $this->transition($request, $order, 'delivered');
    }

    public function cancel(Request $request, int $order)
    {
        return $this->transition($request, $order, 'cancelled');
    }

    /**
     * Gérer les transitions de commande dans une transaction SQL.
     */
    private function transition(Request $request, int $orderId, string $target)
    {
        $validated = $request->validate([
            'notes' => ['nullable', 'string', 'max:2000'],
            'carrier' => ['nullable', 'string', 'max:100'],
            'tracking_number' => ['nullable', 'string', 'max:150'],
        ]);

        $allowedTransitions = [
            'confirmed' => ['pending'],
            'processing' => ['confirmed'],
            'shipped' => ['processing'],
            'delivered' => ['shipped'],
            'cancelled' => ['pending', 'confirmed', 'processing'],
        ];

        $previousStatus = null;

        try {
            DB::transaction(function () use (
                $orderId,
                $target,
                $validated,
                $allowedTransitions,
                &$previousStatus
            ) {
                $order = Order::query()
                    ->whereKey($orderId)
                    ->lockForUpdate()
                    ->firstOrFail();

                $previousStatus = $order->status;
                $allowedFrom = $allowedTransitions[$target] ?? [];

                if (!in_array($previousStatus, $allowedFrom, true)) {
                    throw ValidationException::withMessages([
                        'status' => 'Cette transition est impossible depuis le statut actuel de la commande.',
                    ]);
                }

                $order->load(['items', 'deliveries']);

                $delivery = $order->deliveries->first();

                if (!$delivery) {
                    throw ValidationException::withMessages([
                        'delivery' => 'Aucune livraison associée à cette commande.',
                    ]);
                }

                if ($target === 'cancelled') {
                    $this->releaseReservedStock($order);
                }

                if ($target === 'delivered') {
                    $this->consumeReservedStock($order);
                }

                $now = now();

                $order->status = $target;

                if ($target === 'confirmed') {
                    $order->confirmed_at = $now;
                }

                if ($target === 'cancelled') {
                    $order->cancelled_at = $now;
                }

                if ($target === 'delivered') {
                    $order->delivered_at = $now;
                }

                $order->save();

                $delivery->status = match ($target) {
                    'processing' => 'preparing',
                    'shipped' => 'in_transit',
                    'delivered' => 'delivered',
                    'cancelled' => 'cancelled',
                    default => $delivery->status,
                };

                if ($target === 'shipped') {
                    $delivery->shipped_at = $now;
                    $delivery->carrier = $validated['carrier'] ?? $delivery->carrier;
                    $delivery->tracking_number =
                        $validated['tracking_number'] ?? $delivery->tracking_number;
                }

                if ($target === 'delivered') {
                    $delivery->delivered_at = $now;
                }

                $delivery->save();

                OrderStatusHistory::create([
                    'order_id' => $order->id,
                    'changed_by' => Auth::id(),
                    'from_status' => $previousStatus,
                    'to_status' => $target,
                    'notes' => $validated['notes'] ?? null,
                ]);
            });
        } catch (ValidationException $exception) {
            throw $exception;
        }

        // Notification client après validation de la transaction SQL.
        $orderForEmail = Order::query()
            ->with('deliveries')
            ->find($orderId);

        if (
            $orderForEmail &&
            filter_var($orderForEmail->customer_email, FILTER_VALIDATE_EMAIL) &&
            in_array($target, ['confirmed', 'shipped', 'delivered', 'cancelled'], true)
        ) {
            try {
                Mail::to($orderForEmail->customer_email)->send(
                    new OrderStatusChanged($orderForEmail, $previousStatus ?? '')
                );
            } catch (Throwable $exception) {
                Log::error('Échec de notification de commande.', [
                    'order_id' => $orderId,
                    'status' => $target,
                    'error' => $exception->getMessage(),
                ]);
            }
        }

        return redirect()
            ->route('admin.orders.show', $orderId)
            ->with('success', 'La commande a été mise à jour avec succès.');
    }

    /**
     * Déterminer le statut précédent autorisé.
     */
    private function previousStatus(string $target): string
    {
        return [
            'confirmed' => 'pending',
            'processing' => 'confirmed',
            'shipped' => 'processing',
            'delivered' => 'shipped',
            'cancelled' => 'pending',
        ][$target];
    }

    /**
     * Libérer les quantités réservées lors d'une annulation.
     */
    private function releaseReservedStock(Order $order): void
    {
        foreach ($order->items as $item) {
            if (!$item->product_id) {
                throw ValidationException::withMessages([
                    'stock' => 'Un article ne possède plus de produit associé. Annulation impossible automatiquement.',
                ]);
            }

            $inventory = Inventory::query()
                ->where('product_id', $item->product_id)
                ->where('warehouse_id', $order->warehouse_id)
                ->lockForUpdate()
                ->first();

            if (!$inventory || $inventory->quantity_reserved < $item->quantity) {
                throw ValidationException::withMessages([
                    'stock' => 'La réservation de stock est insuffisante pour libérer cette commande.',
                ]);
            }

            $inventory->quantity_reserved -= $item->quantity;
            $inventory->save();

            StockMovement::create([
                'product_id' => $item->product_id,
                'warehouse_id' => $order->warehouse_id,
                'user_id' => Auth::id(),
                'type' => 'release',
                'quantity' => $item->quantity,
                'unit_cost' => $item->unit_cost,
                'reference_type' => 'order',
                'reference_number' => $order->order_number,
                'notes' => 'Libération de la réservation après annulation de commande.',
                'occurred_at' => now(),
            ]);
        }
    }

    /**
     * Consommer la réservation et diminuer le stock physique à la livraison.
     */
    private function consumeReservedStock(Order $order): void
    {
        foreach ($order->items as $item) {
            if (!$item->product_id) {
                throw ValidationException::withMessages([
                    'stock' => 'Un article ne possède plus de produit associé. Livraison impossible automatiquement.',
                ]);
            }

            $inventory = Inventory::query()
                ->where('product_id', $item->product_id)
                ->where('warehouse_id', $order->warehouse_id)
                ->lockForUpdate()
                ->first();

            if (
                !$inventory ||
                $inventory->quantity_reserved < $item->quantity ||
                $inventory->quantity_on_hand < $item->quantity
            ) {
                throw ValidationException::withMessages([
                    'stock' => 'Le stock physique ou la réservation est insuffisant pour finaliser cette livraison.',
                ]);
            }

            $inventory->quantity_reserved -= $item->quantity;
            $inventory->quantity_on_hand -= $item->quantity;
            $inventory->save();

            StockMovement::create([
                'product_id' => $item->product_id,
                'warehouse_id' => $order->warehouse_id,
                'user_id' => Auth::id(),
                'type' => 'out',
                'quantity' => $item->quantity,
                'unit_cost' => $item->unit_cost,
                'reference_type' => 'order',
                'reference_number' => $order->order_number,
                'notes' => 'Sortie du stock après livraison de la commande.',
                'occurred_at' => now(),
            ]);
        }
    }

    /**
     * Enregistrer explicitement l'encaissement du paiement à la livraison.
     */
    public function collectCash(Request $request, int $order)
    {
        $request->validate([
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($order, $request) {
            $lockedOrder = Order::query()
                ->whereKey($order)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedOrder->status !== 'delivered') {
                throw ValidationException::withMessages([
                    'payment' => 'L’encaissement COD ne peut être enregistré qu’après la livraison.',
                ]);
            }

            if ($lockedOrder->payment_status === 'paid') {
                throw ValidationException::withMessages([
                    'payment' => 'Cette commande est déjà entièrement payée.',
                ]);
            }

            $payment = Payment::query()
                ->where('order_id', $lockedOrder->id)
                ->where('payment_method', 'cash_on_delivery')
                ->where('status', 'pending')
                ->lockForUpdate()
                ->first();

            if (!$payment) {
                throw ValidationException::withMessages([
                    'payment' => 'Aucun paiement COD en attente n’a été trouvé.',
                ]);
            }

            $remaining = $lockedOrder->grand_total - $lockedOrder->amount_paid;

            if ($remaining <= 0) {
                throw ValidationException::withMessages([
                    'payment' => 'Aucun montant restant à encaisser.',
                ]);
            }

            $payment->status = 'paid';
            $payment->paid_at = now();
            $payment->save();

            PaymentTransaction::create([
                'payment_id' => $payment->id,
                'type' => 'charge',
                'status' => 'succeeded',
                'amount' => $remaining,
                'currency' => $payment->currency,
                'provider' => 'cash_on_delivery',
                'provider_transaction_id' => null,
                'idempotency_key' => 'COD-COLLECTION-' . $payment->id,
                'request_payload' => [
                    'order_number' => $lockedOrder->order_number,
                    'notes' => $request->input('notes'),
                ],
                'response_payload' => [
                    'recorded_by' => Auth::id(),
                    'recorded_at' => now()->toISOString(),
                ],
                'processed_at' => now(),
            ]);

            $lockedOrder->amount_paid += $remaining;
            $lockedOrder->payment_status = 'paid';
            $lockedOrder->save();
        });

        return redirect()
            ->route('admin.orders.show', $order)
            ->with('success', 'L’encaissement a été enregistré. Le paiement est maintenant marqué comme payé.');
    }
}
