<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inventory;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class StockController extends Controller
{
    public function index(Request $request)
    {
        $warehouse = Warehouse::where('is_main', true)
            ->where('is_active', true)
            ->firstOrFail();

        $query = Product::query()
            ->with(['inventories' => function ($query) use ($warehouse) {
                $query->where('warehouse_id', $warehouse->id);
            }])
            ->orderBy('name');

        if ($request->filled('search')) {
            $search = trim($request->input('search'));

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        $products = $query->paginate(15)->withQueryString();

        $stats = [
            'products' => Product::count(),
            'tracked' => Inventory::where('warehouse_id', $warehouse->id)->count(),
            'units' => (int) Inventory::where('warehouse_id', $warehouse->id)
                ->sum('quantity_on_hand'),
            'movements' => StockMovement::where('warehouse_id', $warehouse->id)->count(),
        ];

        return view('admin.stock.index', compact(
            'warehouse',
            'products',
            'stats'
        ));
    }

    public function movements(Request $request)
    {
        $warehouse = Warehouse::where('is_main', true)
            ->where('is_active', true)
            ->firstOrFail();

        $query = StockMovement::with(['product:id,name,sku', 'user:id,name'])
            ->where('warehouse_id', $warehouse->id)
            ->latest('occurred_at')
            ->latest('id');

        if ($request->filled('type')) {
            $query->where('type', $request->input('type'));
        }

        if ($request->filled('search')) {
            $search = trim($request->input('search'));

            $query->whereHas('product', function ($productQuery) use ($search) {
                $productQuery->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        $movements = $query->paginate(20)->withQueryString();

        return view('admin.stock.movements', compact(
            'warehouse',
            'movements'
        ));
    }

    public function storeMovement(Request $request)
    {
        $validated = $request->validate([
            'product_id' => [
                'required',
                'integer',
                'exists:products,id',
            ],
            'type' => [
                'required',
                Rule::in(['in', 'out', 'adjustment_in', 'adjustment_out']),
            ],
            'quantity' => ['required', 'integer', 'min:1', 'max:4294967295'],
            'unit_cost' => ['nullable', 'integer', 'min:0'],
            'reference_number' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $warehouse = Warehouse::where('is_main', true)
            ->where('is_active', true)
            ->firstOrFail();

        DB::transaction(function () use ($validated, $warehouse) {
            $inventory = Inventory::where('product_id', $validated['product_id'])
                ->where('warehouse_id', $warehouse->id)
                ->lockForUpdate()
                ->first();

            if (!$inventory) {
                $inventory = Inventory::create([
                    'product_id' => $validated['product_id'],
                    'warehouse_id' => $warehouse->id,
                    'quantity_on_hand' => 0,
                    'quantity_reserved' => 0,
                ]);

                $inventory = Inventory::whereKey($inventory->id)
                    ->lockForUpdate()
                    ->firstOrFail();
            }

            $quantity = (int) $validated['quantity'];
            $type = $validated['type'];

            if (in_array($type, ['in', 'adjustment_in'], true)) {
                $inventory->quantity_on_hand += $quantity;
            } else {
                $available = $inventory->quantity_on_hand
                    - $inventory->quantity_reserved;

                if ($quantity > $available) {
                    throw ValidationException::withMessages([
                        'quantity' => "Stock disponible insuffisant. Quantité disponible : {$available}.",
                    ]);
                }

                $inventory->quantity_on_hand -= $quantity;
            }

            $inventory->save();

            StockMovement::create([
                'product_id' => $validated['product_id'],
                'warehouse_id' => $warehouse->id,
                'user_id' => auth()->id(),
                'type' => $type,
                'quantity' => $quantity,
                'unit_cost' => $validated['unit_cost'] ?? null,
                'reference_type' => 'manual',
                'reference_number' => $validated['reference_number'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'occurred_at' => now(),
            ]);
        }, 3);

        return redirect()
            ->route('admin.stock.index')
            ->with('success', 'Mouvement de stock enregistré avec succès.');
    }
}
