<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query()
            ->with(['category', 'brand', 'primaryImage']);

        if ($request->filled('search')) {
            $search = trim($request->input('search'));

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->input('category_id'));
        }

        if ($request->filled('brand_id')) {
            $query->where('brand_id', $request->input('brand_id'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $products = $query
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();
        $brands = Brand::orderBy('name')->get();

        return view('admin.products.index', compact(
            'products',
            'categories',
            'brands'
        ));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        $brands = Brand::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.products.create', compact(
            'categories',
            'brands'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => [
                'required',
                'integer',
                'exists:categories,id',
            ],
            'brand_id' => [
                'nullable',
                'integer',
                'exists:brands,id',
            ],
            'name' => ['required', 'string', 'max:200'],
            'sku' => [
                'required',
                'string',
                'max:100',
                'unique:products,sku',
            ],
            'short_description' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string'],
            'purchase_price' => ['nullable', 'integer', 'min:0'],
            'selling_price' => ['required', 'integer', 'min:0'],
            'promotion_enabled' => ['nullable', 'boolean'],
            'discount_type' => ['required_if:promotion_enabled,1', Rule::in(['percentage', 'fixed_amount'])],
            'discount_value' => ['required_if:promotion_enabled,1', 'integer', 'min:1'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'status' => [
                'required',
                Rule::in(['draft', 'published', 'archived']),
            ],
            'is_featured' => ['nullable', 'boolean'],
            'weight' => ['nullable', 'numeric', 'min:0'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'images' => ['nullable', 'array', 'max:8'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $this->validatePromotion($request, (int) $validated['selling_price']);
        $promotionData = $this->promotionPayload($request);

        unset(
            $validated['images'],
            $validated['promotion_enabled'],
            $validated['discount_type'],
            $validated['discount_value'],
            $validated['starts_at'],
            $validated['ends_at']
        );

        $validated['slug'] = $this->generateUniqueSlug($validated['name']);
        $validated['is_featured'] = $request->boolean('is_featured');

        $validated['published_at'] = $validated['status'] === 'published'
            ? now()
            : null;

        $product = DB::transaction(function () use ($validated, $promotionData) {
            $product = Product::create($validated);
            $this->syncPromotion($product, $promotionData);

            return $product;
        });

        $this->storeProductImages($request, $product);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produit créé avec succès.');
    }

    public function show(Product $product)
    {
        return redirect()->route('admin.products.edit', $product);
    }

    public function edit(Product $product)
    {
        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        $brands = Brand::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.products.edit', compact(
            'product',
            'categories',
            'brands'
        ));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'category_id' => [
                'required',
                'integer',
                'exists:categories,id',
            ],
            'brand_id' => [
                'nullable',
                'integer',
                'exists:brands,id',
            ],
            'name' => ['required', 'string', 'max:200'],
            'sku' => [
                'required',
                'string',
                'max:100',
                Rule::unique('products', 'sku')->ignore($product->id),
            ],
            'short_description' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string'],
            'purchase_price' => ['nullable', 'integer', 'min:0'],
            'selling_price' => ['required', 'integer', 'min:0'],
            'promotion_enabled' => ['nullable', 'boolean'],
            'discount_type' => ['required_if:promotion_enabled,1', Rule::in(['percentage', 'fixed_amount'])],
            'discount_value' => ['required_if:promotion_enabled,1', 'integer', 'min:1'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'status' => [
                'required',
                Rule::in(['draft', 'published', 'archived']),
            ],
            'is_featured' => ['nullable', 'boolean'],
            'weight' => ['nullable', 'numeric', 'min:0'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'images' => ['nullable', 'array', 'max:8'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $this->validatePromotion($request, (int) $validated['selling_price']);
        $promotionData = $this->promotionPayload($request);

        unset(
            $validated['images'],
            $validated['promotion_enabled'],
            $validated['discount_type'],
            $validated['discount_value'],
            $validated['starts_at'],
            $validated['ends_at']
        );

        if ($product->name !== $validated['name']) {
            $validated['slug'] = $this->generateUniqueSlug(
                $validated['name'],
                $product->id
            );
        }

        $validated['is_featured'] = $request->boolean('is_featured');

        if ($validated['status'] === 'published') {
            $validated['published_at'] = $product->published_at ?? now();
        } else {
            $validated['published_at'] = null;
        }

        DB::transaction(function () use ($product, $validated, $promotionData) {
            $product->update($validated);
            $this->syncPromotion($product, $promotionData);
        });

        $this->storeProductImages($request, $product);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produit modifié avec succès.');
    }

    public function setPrimaryImage(Product $product, int $image)
    {
        $productImage = $product->images()->findOrFail($image);

        DB::transaction(function () use ($product, $productImage) {
            $product->images()->update(['is_primary' => false]);
            $productImage->update(['is_primary' => true]);
        });

        return redirect()
            ->route('admin.products.edit', $product)
            ->with('success', 'Photo principale mise à jour.');
    }

    public function destroyImage(Product $product, int $image)
    {
        $productImage = $product->images()->findOrFail($image);
        $imagePath = $productImage->image_path;
        $wasPrimary = $productImage->is_primary;

        DB::transaction(function () use ($product, $productImage, $wasPrimary) {
            $productImage->delete();

            if ($wasPrimary) {
                $nextImage = $product->images()
                    ->orderBy('sort_order')
                    ->orderBy('id')
                    ->first();

                if ($nextImage) {
                    $nextImage->update(['is_primary' => true]);
                }
            }
        });

        Storage::disk('public')->delete($imagePath);

        return redirect()
            ->route('admin.products.edit', $product)
            ->with('success', 'Photo supprimée avec succès.');
    }

    public function destroy(Product $product)
    {
        $product->update([
            'status' => 'archived',
            'published_at' => null,
        ]);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produit archivé. Son historique de stock est conservé.');
    }

    private function validatePromotion(Request $request, int $sellingPrice): void
    {
        if (!$request->boolean('promotion_enabled')) {
            return;
        }

        $type = $request->input('discount_type');
        $rawValue = $request->input('discount_value');
        $value = (int) $rawValue;

        if (!in_array($type, ['percentage', 'fixed_amount'], true)) {
            throw ValidationException::withMessages([
                'discount_type' => 'Veuillez choisir un type de réduction valide.'
            ]);
        }

        if ($rawValue === null || $rawValue === '' || $value < 1) {
            throw ValidationException::withMessages([
                'discount_value' => 'Veuillez saisir une valeur de réduction valide.'
            ]);
        }

        if ($sellingPrice <= 1) {
            throw ValidationException::withMessages([
                'selling_price' => 'Le prix de vente doit être supérieur à 1 GNF pour activer une promotion.'
            ]);
        }

        if ($type === 'percentage' && $value >= 100) {
            throw ValidationException::withMessages([
                'discount_value' => 'La réduction en pourcentage doit être inférieure à 100 %.'
            ]);
        }

        if ($type === 'fixed_amount' && $value >= $sellingPrice) {
            throw ValidationException::withMessages([
                'discount_value' => 'La réduction doit être inférieure au prix de vente.'
            ]);
        }
    }

    private function promotionPayload(Request $request): ?array
    {
        if (!$request->boolean('promotion_enabled')) {
            return null;
        }

        return [
            'discount_type' => $request->input('discount_type'),
            'discount_value' => (int) $request->input('discount_value'),
            'starts_at' => $request->input('starts_at') ?: null,
            'ends_at' => $request->input('ends_at') ?: null,
            'is_active' => true,
        ];
    }

    private function syncPromotion(Product $product, ?array $promotionData): void
    {
        if ($promotionData !== null) {
            $product->promotion()->updateOrCreate([], $promotionData);
            return;
        }

        $product->promotion()->update(['is_active' => false]);
    }

    private function storeProductImages(Request $request, Product $product): void
    {
        $images = $request->file('images', []);

        if (empty($images)) {
            return;
        }

        $hasPrimary = $product->images()->where('is_primary', true)->exists();
        $sortOrder = (int) ($product->images()->max('sort_order') ?? -1) + 1;

        foreach ($images as $image) {
            $imagePath = $image->store('products/' . $product->id, 'public');

            if (!$imagePath) {
                throw new \RuntimeException('Impossible d’enregistrer une photo du produit.');
            }

            $product->images()->create([
                'image_path' => $imagePath,
                'alt_text' => $product->name,
                'is_primary' => !$hasPrimary,
                'sort_order' => $sortOrder++,
            ]);

            $hasPrimary = true;
        }
    }

    private function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($name);

        if ($baseSlug === '') {
            $baseSlug = 'produit';
        }

        $slug = $baseSlug;
        $counter = 1;

        while (
            Product::where('slug', $slug)
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
