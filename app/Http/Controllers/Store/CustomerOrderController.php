<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerOrderController extends Controller
{
    public function index(Request $request)
    {
        $data = $request->validate([
            'status' => [
                'nullable',
                'in:pending,awaiting_shipping_fee,awaiting_customer_confirmation,confirmed,processing,shipped,delivered,cancelled',
            ],
        ]);

        $customerOrders = Auth::user()->orders();

        $orders = $customerOrders
            ->withCount('items')
            ->when($data['status'] ?? null, function ($query, $status) {
                $query->where('status', $status);
            })
            ->latest('created_at')
            ->paginate(10)
            ->withQueryString();

        $statistics = [
            'total' => Auth::user()->orders()->count(),
            'pending' => Auth::user()->orders()->where('status', 'pending')->count(),
            'awaiting_shipping_fee' => Auth::user()->orders()
                ->where('status', 'awaiting_shipping_fee')->count(),
            'awaiting_customer_confirmation' => Auth::user()->orders()
                ->where('status', 'awaiting_customer_confirmation')->count(),
            'processing' => Auth::user()->orders()
                ->whereIn('status', ['confirmed', 'processing', 'shipped'])
                ->count(),
            'delivered' => Auth::user()->orders()->where('status', 'delivered')->count(),
        ];

        return view('store.orders.index', compact('orders', 'statistics'));
    }

    public function show(int $order)
    {
        $order = Auth::user()->orders()
            ->with([
                'items',
                'payments' => function ($query) {
                    $query->latest('created_at');
                },
                'deliveries' => function ($query) {
                    $query->latest('created_at');
                },
                'statusHistories' => function ($query) {
                    $query->orderBy('created_at');
                },
            ])
            ->findOrFail($order);

        return view('store.orders.show', compact('order'));
    }

    public function downloadDocument(int $order)
    {
        $order = Auth::user()->orders()
            ->with([
                'items',
                'payments',
                'deliveries',
            ])
            ->findOrFail($order);

        $isPaid = $order->payment_status === 'paid'
            && (float) $order->amount_paid >= (float) $order->grand_total;

        $pdf = Pdf::loadView('store.orders.pdf', [
            'order' => $order,
            'isPaid' => $isPaid,
        ])->setPaper('a4', 'portrait');

        $safeNumber = preg_replace(
            '/[^A-Za-z0-9_-]/',
            '-',
            $order->order_number
        );

        $prefix = $isPaid ? 'facture-' : 'commande-';

        return $pdf->download($prefix . $safeNumber . '.pdf');
    }
}
