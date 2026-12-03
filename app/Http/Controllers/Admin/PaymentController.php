<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    private const STATUSES = [
        'pending',
        'processing',
        'paid',
        'failed',
        'cancelled',
        'refunded',
        'partially_refunded',
    ];

    private const METHODS = [
        'cash_on_delivery',
    ];

    public function index(Request $request)
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:150'],
            'status' => ['nullable', 'in:' . implode(',', self::STATUSES)],
            'payment_method' => ['nullable', 'in:' . implode(',', self::METHODS)],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ]);

        $query = Payment::query()
            ->with([
                'order:id,order_number,customer_name,customer_phone,grand_total,currency,status,payment_status',
            ]);

        if (!empty($filters['search'])) {
            $search = $filters['search'];

            $query->where(function ($q) use ($search) {
                $q->where('payment_reference', 'like', "%{$search}%")
                    ->orWhereHas('order', function ($orderQuery) use ($search) {
                        $orderQuery->where('order_number', 'like', "%{$search}%")
                            ->orWhere('customer_name', 'like', "%{$search}%")
                            ->orWhere('customer_phone', 'like', "%{$search}%")
                            ->orWhere('customer_email', 'like', "%{$search}%");
                    });
            });
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['payment_method'])) {
            $query->where('payment_method', $filters['payment_method']);
        }

        if (!empty($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }

        $payments = $query
            ->latest('created_at')
            ->paginate(15)
            ->withQueryString();

        $stats = [
            'total' => Payment::count(),
            'paid_count' => Payment::where('status', 'paid')->count(),
            'pending_count' => Payment::where('status', 'pending')->count(),
            'failed_count' => Payment::where('status', 'failed')->count(),
            'paid_amount' => Payment::where('status', 'paid')->sum('amount'),
            'pending_amount' => Payment::where('status', 'pending')->sum('amount'),
        ];

        return view('admin.payments.index', [
            'payments' => $payments,
            'stats' => $stats,
            'statuses' => self::STATUSES,
            'methods' => self::METHODS,
        ]);
    }

    public function show(int $payment)
    {
        $payment = Payment::query()
            ->with([
                'order.items',
                'transactions' => fn ($query) => $query->orderByDesc('created_at'),
            ])
            ->findOrFail($payment);

        return view('admin.payments.show', [
            'payment' => $payment,
        ]);
    }
}
