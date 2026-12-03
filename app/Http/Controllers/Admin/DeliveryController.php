<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Delivery;
use Illuminate\Http\Request;

class DeliveryController extends Controller
{
    private const STATUSES = [
        'pending',
        'preparing',
        'picked_up',
        'in_transit',
        'delivered',
        'failed',
        'returned',
        'cancelled',
    ];

    public function index(Request $request)
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:150'],
            'status' => ['nullable', 'in:' . implode(',', self::STATUSES)],
            'delivery_method' => ['nullable', 'string', 'max:50'],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ]);

        $query = Delivery::query()->with([
            'order:id,order_number,customer_name,customer_phone,grand_total,currency,status',
        ]);

        if (!empty($filters['search'])) {
            $search = $filters['search'];

            $query->where(function ($q) use ($search) {
                $q->where('delivery_number', 'like', "%{$search}%")
                    ->orWhere('tracking_number', 'like', "%{$search}%")
                    ->orWhere('recipient_name', 'like', "%{$search}%")
                    ->orWhere('recipient_phone', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%")
                    ->orWhereHas('order', function ($orderQuery) use ($search) {
                        $orderQuery->where('order_number', 'like', "%{$search}%")
                            ->orWhere('customer_name', 'like', "%{$search}%");
                    });
            });
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['delivery_method'])) {
            $query->where('delivery_method', $filters['delivery_method']);
        }

        if (!empty($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }

        $deliveries = $query->latest('created_at')
            ->paginate(15)
            ->withQueryString();

        $stats = [
            'total' => Delivery::count(),
            'pending' => Delivery::where('status', 'pending')->count(),
            'preparing' => Delivery::where('status', 'preparing')->count(),
            'in_transit' => Delivery::where('status', 'in_transit')->count(),
            'delivered' => Delivery::where('status', 'delivered')->count(),
            'failed' => Delivery::where('status', 'failed')->count(),
            'cancelled' => Delivery::where('status', 'cancelled')->count(),
        ];

        $methods = Delivery::query()
            ->whereNotNull('delivery_method')
            ->where('delivery_method', '!=', '')
            ->distinct()
            ->orderBy('delivery_method')
            ->pluck('delivery_method');

        return view('admin.deliveries.index', [
            'deliveries' => $deliveries,
            'stats' => $stats,
            'statuses' => self::STATUSES,
            'methods' => $methods,
        ]);
    }

    public function show(int $delivery)
    {
        $delivery = Delivery::query()
            ->with([
                'order.items',
                'order.statusHistories',
            ])
            ->findOrFail($delivery);

        return view('admin.deliveries.show', [
            'delivery' => $delivery,
        ]);
    }
}
