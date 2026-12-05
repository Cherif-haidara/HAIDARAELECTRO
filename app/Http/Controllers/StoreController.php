<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Mail\ContactMessage;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;

class StoreController extends Controller
{
    private function publishedProducts()
    {
        return Product::query()
            ->where('status', 'published')
            ->where(function ($query) {
                $query->whereNull('published_at')
                    ->orWhere('published_at', '<=', now());
            })
            ->with(['category', 'brand', 'primaryImage', 'promotion']);
    }

    public function products(Request $request)
    {
        $query = $this->publishedProducts();

        if ($request->filled('q')) {
            $search = trim($request->input('q'));

            $query->where(function ($builder) use ($search) {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('short_description', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $category = Category::query()
                ->where('slug', $request->input('category'))
                ->where('is_active', true)
                ->firstOrFail();

            $categoryIds = collect([$category->id])
                ->merge($category->children()->where('is_active', true)->pluck('id'));

            $query->whereIn('category_id', $categoryIds);
        }

        $products = $query->latest()->paginate(12)->withQueryString();

        $categories = Category::query()
            ->whereNull('parent_id')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('store.products', compact('products', 'categories'));
    }

    public function showProduct(Product $product)
    {
        abort_unless(
            $product->status === 'published'
            && ($product->published_at === null || $product->published_at->lte(now())),
            404
        );

        $product->load([
            'category',
            'brand',
            'images' => function ($query) {
                $query->orderByDesc('is_primary')
                    ->orderBy('sort_order')
                    ->orderBy('id');
            },
            'primaryImage',
            'promotion',
        ]);

        return view('store.product', compact('product'));
    }

    public function categories()
    {
        $categories = Category::query()
            ->whereNull('parent_id')
            ->where('is_active', true)
            ->with([
                'children' => function ($query) {
                    $query->where('is_active', true)
                        ->orderBy('sort_order')
                        ->orderBy('name');
                },
            ])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('store.categories', compact('categories'));
    }

    public function category(Category $category)
    {
        abort_unless($category->is_active, 404);

        $categoryIds = collect([$category->id])
            ->merge($category->children()->where('is_active', true)->pluck('id'));

        $products = $this->publishedProducts()
            ->whereIn('category_id', $categoryIds)
            ->latest()
            ->paginate(12);

        return view('store.category', compact('category', 'products'));
    }

    public function promotions()
    {
        $now = now();

        $products = $this->publishedProducts()
            ->whereHas('promotion', function ($query) use ($now) {
                $query->where('is_active', true)
                    ->where(function ($dates) use ($now) {
                        $dates->whereNull('starts_at')
                            ->orWhere('starts_at', '<=', $now);
                    })
                    ->where(function ($dates) use ($now) {
                        $dates->whereNull('ends_at')
                            ->orWhere('ends_at', '>=', $now);
                    });
            })
            ->latest()
            ->paginate(12);

        return view('store.promotions', compact('products'));
    }


    public function about()
    {
        return view('store.about');
    }

    public function delivery()
    {
        return view('store.delivery');
    }

    public function terms()
    {
        return view('store.terms');
    }

    public function help()
    {
        return view('store.help');
    }

    public function contact()
    {
        return view('store.contact');
    }


    public function sendContactMessage(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
        ]);

        Mail::to('haidarawordbusy@gmail.com')
            ->send(new ContactMessage($validated));

        return redirect()
            ->route('store.contact')
            ->with('contact_success', 'Votre message a bien été envoyé. Notre équipe vous répondra rapidement.');
    }

    public function account()
    {
        $customer = auth()->user();

        $orders = $customer->orders()
            ->withCount('items')
            ->latest('created_at')
            ->limit(3)
            ->get();

        $statistics = [
            'total' => $customer->orders()->count(),
            'pending' => $customer->orders()
                ->where('status', 'pending')->count(),
            'in_progress' => $customer->orders()
                ->whereIn('status', ['confirmed', 'processing', 'shipped'])
                ->count(),
            'delivered' => $customer->orders()
                ->where('status', 'delivered')->count(),
        ];

        return view('store.account', compact('orders', 'statistics'));
    }

    public function cart()
    {
        return view('store.cart');
    }
}
