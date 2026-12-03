<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Delivery;
use App\Models\Inventory;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\URL;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    /**
     * Afficher le formulaire de commande.
     */
    public function index()
    {
        if (Auth::check() && Auth::user()->is_admin) {
            return redirect()->route('admin.dashboard');
        }

        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()
                ->route('store.cart')
                ->with('error', 'Votre panier est vide.');
        }

        $warehouse = Warehouse::query()
            ->where('is_active', true)
            ->where('is_main', true)
            ->first();

        if (!$warehouse) {
            return redirect()
                ->route('store.cart')
                ->with('error', 'Aucun entrepôt principal actif.');
        }

        $products = Product::query()
            ->whereIn('id', array_keys($cart))
            ->where('status', 'published')
            ->where(function ($query) {
                $query->whereNull('published_at')
                    ->orWhere('published_at', '<=', now());
            })
            ->with(['primaryImage', 'promotion'])
            ->get()
            ->keyBy('id');

        $items = collect();
        $total = 0;
        $regularTotal = 0;
        $discountTotal = 0;

        foreach ($cart as $productId => $quantity) {
            $product = $products->get($productId);

            if (!$product) {
                continue;
            }

            $inventory = Inventory::query()
                ->where('product_id', $product->id)
                ->where('warehouse_id', $warehouse->id)
                ->first();

            $available = $inventory
                ? $inventory->available_quantity
                : 0;

            $quantity = (int) $quantity;
            $regularSubtotal = (int) $product->selling_price * $quantity;
            $itemDiscount = (int) $product->discount_amount * $quantity;
            $subtotal = $regularSubtotal - $itemDiscount;

            $items->push([
                'product' => $product,
                'quantity' => $quantity,
                'available' => $available,
                'regular_subtotal' => $regularSubtotal,
                'discount_amount' => $itemDiscount,
                'subtotal' => $subtotal,
                'is_available' => $available >= $quantity,
            ]);

            $regularTotal += $regularSubtotal;
            $discountTotal += $itemDiscount;
            $total += $subtotal;
        }

        if ($items->isEmpty()) {
            return redirect()
                ->route('store.cart')
                ->with('error', 'Aucun produit valide dans votre panier.');
        }

        return view('store.checkout', compact(
            'items',
            'total',
            'regularTotal',
            'discountTotal',
            'warehouse'
        ));
    }

    /**
     * Enregistrer une nouvelle commande.
     */
    public function store(Request $request)
    {
        if (Auth::check() && Auth::user()->is_admin) {
            return redirect()->route('admin.dashboard');
        }

        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()
                ->route('store.cart')
                ->with('error', 'Votre panier est vide.');
        }

        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_email' => ['nullable', 'email', 'max:255'],
            'customer_phone' => ['required', 'string', 'max:30'],

            'recipient_name' => ['required', 'string', 'max:255'],
            'recipient_phone' => ['required', 'string', 'max:30'],

            'shipping_address_line1' => ['required', 'string', 'max:255'],
            'shipping_address_line2' => ['nullable', 'string', 'max:255'],
            'shipping_city' => ['required', 'string', 'max:150'],
            'shipping_region' => ['nullable', 'string', 'max:150'],
            'shipping_postal_code' => ['nullable', 'string', 'max:30'],
            'shipping_country' => ['required', 'string', 'max:255'],

            'customer_note' => ['nullable', 'string', 'max:2000'],
            'payment_method' => ['required', 'in:cash_on_delivery'],
        ]);

        $warehouse = Warehouse::query()
            ->where('is_active', true)
            ->where('is_main', true)
            ->first();

        if (!$warehouse) {
            throw ValidationException::withMessages([
                'shipping_address_line1' =>
                    'Aucun entrepôt principal actif. Veuillez réessayer plus tard.',
            ]);
        }

        $order = DB::transaction(function () use (
            $validated,
            $cart,
            $warehouse
        ) {
            $productIds = array_map('intval', array_keys($cart));

            $products = Product::query()
                ->whereIn('id', $productIds)
                ->where('status', 'published')
                ->where(function ($query) {
                    $query->whereNull('published_at')
                        ->orWhere('published_at', '<=', now());
                })
                ->with(['promotion' => function ($query) {
                    $query->lockForUpdate();
                }])
                ->orderBy('id')
                ->get()
                ->keyBy('id');

            if ($products->count() !== count($productIds)) {
                throw ValidationException::withMessages([
                    'cart' =>
                        'Un ou plusieurs produits ne sont plus disponibles. Vérifiez votre panier.',
                ]);
            }

            $preparedItems = [];
            $subtotal = 0;
            $discountTotal = 0;

            foreach ($cart as $productId => $quantity) {
                $productId = (int) $productId;
                $quantity = filter_var($quantity, FILTER_VALIDATE_INT);

                if ($quantity === false || $quantity < 1 || $quantity > 99) {
                    throw ValidationException::withMessages([
                        'cart' => 'Une quantité dans votre panier est invalide.',
                    ]);
                }

                $product = $products->get($productId);

                $inventory = Inventory::query()
                    ->where('product_id', $productId)
                    ->where('warehouse_id', $warehouse->id)
                    ->lockForUpdate()
                    ->first();

                if (!$inventory) {
                    throw ValidationException::withMessages([
                        'cart' => "Le stock de {$product->name} n'est pas disponible.",
                    ]);
                }

                $available = (int) $inventory->quantity_on_hand
                    - (int) $inventory->quantity_reserved;

                if ($quantity > $available) {
                    throw ValidationException::withMessages([
                        'cart' =>
                            "Stock insuffisant pour {$product->name}. Quantité disponible : {$available}.",
                    ]);
                }

                $unitPrice = (int) $product->selling_price;
                $promotion = $product->activePromotion();
                $unitDiscount = $promotion
                    ? (int) $product->discount_amount
                    : 0;

                $lineSubtotal = $unitPrice * $quantity;
                $lineDiscount = $unitDiscount * $quantity;
                $lineTotal = $lineSubtotal - $lineDiscount;

                $productOptions = null;

                if ($promotion && $unitDiscount > 0) {
                    $productOptions = [
                        'promotion' => [
                            'id' => $promotion->id,
                            'discount_type' => $promotion->discount_type,
                            'discount_value' => (int) $promotion->discount_value,
                            'unit_price_before_discount' => $unitPrice,
                            'unit_discount' => $unitDiscount,
                            'unit_price_after_discount' => $unitPrice - $unitDiscount,
                            'starts_at' => $promotion->starts_at?->toIso8601String(),
                            'ends_at' => $promotion->ends_at?->toIso8601String(),
                        ],
                    ];
                }

                $preparedItems[] = [
                    'product' => $product,
                    'inventory' => $inventory,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'line_subtotal' => $lineSubtotal,
                    'discount_amount' => $lineDiscount,
                    'line_total' => $lineTotal,
                    'product_options' => $productOptions,
                ];

                $subtotal += $lineSubtotal;
                $discountTotal += $lineDiscount;
            }

            // Les frais de livraison restent à zéro pour cette première version.
            $shippingFee = 0;
            $grandTotal = $subtotal + $shippingFee - $discountTotal;

            $order = Order::create([
                'order_number' => $this->generateOrderNumber(),
                'user_id' => Auth::check() ? Auth::id() : null,
                'warehouse_id' => $warehouse->id,
                'status' => 'pending',
                'payment_status' => 'pending',

                'customer_name' => $validated['customer_name'],
                'customer_email' => $validated['customer_email'] ?? null,
                'customer_phone' => $validated['customer_phone'],
                'recipient_name' => $validated['recipient_name'],

                'shipping_address_line1' => $validated['shipping_address_line1'],
                'shipping_address_line2' => $validated['shipping_address_line2'] ?? null,
                'shipping_city' => $validated['shipping_city'],
                'shipping_region' => $validated['shipping_region'] ?? null,
                'shipping_postal_code' => $validated['shipping_postal_code'] ?? null,
                'shipping_country' => $validated['shipping_country'],

                'delivery_method' => 'standard',
                'currency' => 'GNF',
                'items_subtotal' => $subtotal,
                'discount_total' => $discountTotal,
                'shipping_fee' => $shippingFee,
                'grand_total' => $grandTotal,
                'amount_paid' => 0,
                'amount_refunded' => 0,
                'customer_note' => $validated['customer_note'] ?? null,
                'placed_at' => now(),
            ]);

            foreach ($preparedItems as $item) {
                $product = $item['product'];
                $inventory = $item['inventory'];
                $quantity = $item['quantity'];

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_sku' => $product->sku,
                    'quantity' => $quantity,
                    'unit_price' => $item['unit_price'],
                    'unit_cost' => $product->purchase_price,
                    'line_subtotal' => $item['line_subtotal'],
                    'discount_amount' => $item['discount_amount'],
                    'line_total' => $item['line_total'],
                    'product_options' => $item['product_options'],
                ]);

                // Réserver le stock sans diminuer le stock physique.
                $inventory->quantity_reserved += $quantity;
                $inventory->save();

                StockMovement::create([
                    'product_id' => $product->id,
                    'warehouse_id' => $warehouse->id,
                    'user_id' => Auth::id(),
                    'type' => 'reservation',
                    'quantity' => $quantity,
                    'reference_type' => 'order',
                    'reference_number' => $order->order_number,
                    'notes' => 'Réservation du stock pour une nouvelle commande.',
                    'occurred_at' => now(),
                ]);
            }

            Payment::create([
                'order_id' => $order->id,
                'payment_method' => 'cash_on_delivery',
                'provider' => null,
                'amount' => $grandTotal,
                'currency' => 'GNF',
                'status' => 'pending',
                'payment_reference' => 'COD-' . $order->order_number,
            ]);

            Delivery::create([
                'order_id' => $order->id,
                'warehouse_id' => $warehouse->id,
                'delivery_number' => $this->generateDeliveryNumber(),
                'delivery_method' => 'standard',
                'recipient_name' => $validated['recipient_name'],
                'recipient_phone' => $validated['recipient_phone'],
                'address_line1' => $validated['shipping_address_line1'],
                'address_line2' => $validated['shipping_address_line2'] ?? null,
                'city' => $validated['shipping_city'],
                'region' => $validated['shipping_region'] ?? null,
                'postal_code' => $validated['shipping_postal_code'] ?? null,
                'country' => $validated['shipping_country'],
                'delivery_fee' => $shippingFee,
                'status' => 'pending',
            ]);

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'changed_by' => Auth::id(),
                'from_status' => null,
                'to_status' => 'pending',
                'notes' => 'Commande créée depuis la boutique en ligne.',
            ]);

            return $order;
        }, 3);

        // Le panier n'est vidé qu'après la validation de toute la transaction.
        session()->forget('cart');
        session(['last_order_id' => $order->id]);

        $confirmationUrl = URL::temporarySignedRoute(
            'store.checkout.success',
            now()->addHours(24),
            ['orderNumber' => $order->order_number],
            false
        );

        return redirect()->to($confirmationUrl);
    }

    /**
     * Afficher la confirmation de commande.
     */
    public function success(string $orderNumber)
    {
        $order = Order::query()
            ->with(['items', 'payments', 'deliveries'])
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        if ($order->user_id !== null) {
            abort_unless(
                Auth::check() && (int) $order->user_id === (int) Auth::id(),
                403
            );
        }

        return view('store.checkout-success', compact('order'));
    }

    /**
     * Générer un numéro de commande unique.
     */
    private function generateOrderNumber(): string
    {
        do {
            $number = 'HE-' . now()->format('Ymd') . '-' . Str::upper(Str::random(8));
        } while (Order::where('order_number', $number)->exists());

        return $number;
    }

    /**
     * Générer un numéro de livraison unique.
     */
    private function generateDeliveryNumber(): string
    {
        do {
            $number = 'LIV-' . now()->format('Ymd') . '-' . Str::upper(Str::random(8));
        } while (Delivery::where('delivery_number', $number)->exists());

        return $number;
    }
}
