<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Inventory;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    /**
     * Afficher le panier.
     */
    public function index()
    {
        $cart = session('cart', []);

        $warehouse = Warehouse::query()
            ->where('is_active', true)
            ->where('is_main', true)
            ->first();

        $products = Product::query()
            ->whereIn('id', array_keys($cart))
            ->where('status', 'published')
            ->with([
                'primaryImage',
                'promotion',
                'inventories' => function ($query) {
                    $query->whereHas('warehouse', function ($warehouseQuery) {
                        $warehouseQuery
                            ->where('is_active', true)
                            ->where('is_main', true);
                    });
                },
            ])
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

            $inventory = $product->inventories->first();
            $available = $inventory
                ? $inventory->available_quantity
                : 0;

            $quantity = (int) $quantity;
            $regularSubtotal = (int) $product->selling_price * $quantity;
            $itemDiscount = (int) $product->discount_amount * $quantity;
            $subtotal = $regularSubtotal - $itemDiscount;

            $regularTotal += $regularSubtotal;
            $discountTotal += $itemDiscount;
            $total += $subtotal;

            $items->push([
                'product' => $product,
                'quantity' => $quantity,
                'available' => $available,
                'regular_subtotal' => $regularSubtotal,
                'discount_amount' => $itemDiscount,
                'subtotal' => $subtotal,
                'is_available' => $warehouse !== null
                    && $available >= $quantity,
            ]);
        }

        return view('store.cart', compact('items', 'total', 'regularTotal', 'discountTotal'));
    }

    /**
     * Ajouter un produit au panier.
     */
    public function add(Request $request, Product $product)
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        abort_unless(
            $product->status === 'published'
            && ($product->published_at === null || $product->published_at->lte(now())),
            404
        );

        $warehouse = Warehouse::query()
            ->where('is_active', true)
            ->where('is_main', true)
            ->first();

        if (!$warehouse) {
            return back()->with('error', 'Aucun entrepôt principal actif.');
        }

        $cart = session('cart', []);
        $requestedQuantity = (int) $validated['quantity'];
        $currentQuantity = (int) ($cart[$product->id] ?? 0);
        $newQuantity = $currentQuantity + $requestedQuantity;

        $inventory = DB::transaction(function () use ($product, $warehouse) {
            return Inventory::query()
                ->where('product_id', $product->id)
                ->where('warehouse_id', $warehouse->id)
                ->lockForUpdate()
                ->first();
        });

        $available = $inventory
            ? $inventory->available_quantity
            : 0;

        if ($newQuantity > $available) {
            return back()->with(
                'error',
                'Stock insuffisant. Quantité disponible : ' . $available
            );
        }

        $cart[$product->id] = $newQuantity;

        session(['cart' => $cart]);

        return redirect()
            ->route('store.cart')
            ->with('success', 'Produit ajouté au panier.');
    }

    /**
     * Modifier la quantité d'un produit.
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        $warehouse = Warehouse::query()
            ->where('is_active', true)
            ->where('is_main', true)
            ->first();

        $inventory = $warehouse
            ? Inventory::query()
                ->where('product_id', $product->id)
                ->where('warehouse_id', $warehouse->id)
                ->first()
            : null;

        $available = $inventory
            ? $inventory->available_quantity
            : 0;

        $quantity = (int) $validated['quantity'];

        if ($quantity > $available) {
            return back()->with(
                'error',
                'Stock insuffisant. Quantité disponible : ' . $available
            );
        }

        $cart = session('cart', []);
        $cart[$product->id] = $quantity;

        session(['cart' => $cart]);

        return back()->with('success', 'Quantité mise à jour.');
    }

    /**
     * Supprimer un produit du panier.
     */
    public function remove(Product $product)
    {
        $cart = session('cart', []);

        unset($cart[$product->id]);

        session(['cart' => $cart]);

        return back()->with('success', 'Produit retiré du panier.');
    }
}
