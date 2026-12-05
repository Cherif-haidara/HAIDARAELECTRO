@extends('layouts.store')

@section('title', $category->name . ' — HAIDARAELECTRO')

@section('content')
<section class="section-container" style="padding-top:45px;padding-bottom:60px">
    <div class="section-heading">
        <div>
            <span class="section-eyebrow">CATÉGORIE</span>
            <h2>{{ $category->name }}</h2>
            <p>{{ $category->description ?: 'Découvrez les produits de cette catégorie.' }}</p>
        </div>
        <a href="{{ route('store.categories') }}" class="text-link">Toutes les catégories →</a>
    </div>

    @if($products->isNotEmpty())
        <div class="products-grid">
            @foreach($products as $product)
                <article class="product-card">
                    <div class="product-card-image" style="position:relative">
                        <a href="{{ route('store.product', $product->slug) }}" style="display:block;">
                            @if($product->primaryImage)
                                <img src="{{ \Illuminate\Support\Facades\Storage::url($product->primaryImage->image_path) }}" alt="{{ $product->primaryImage->alt_text ?: $product->name }}" loading="lazy">
                            @else
                                <div class="product-image-placeholder"><span>📦</span></div>
                            @endif
                        </a>
                       @if($product->discount_amount > 0)
                           <span style="position:absolute;top:12px;left:12px;background:#DC2626;color:white;padding:7px 11px;border-radius:6px;font-size:12px;font-weight:800">
                               PROMO
                           </span>
                       @endif
                    </div>
                    <div class="product-card-body">
                        <h3><a href="{{ route('store.product', $product->slug) }}" style="color:inherit;text-decoration:none;">{{ $product->name }}</a></h3>
                        @if($product->short_description)<p class="product-card-description">{{ $product->short_description }}</p>@endif
                        @if($product->discount_amount > 0)
                            <div style="color:#64748B;text-decoration:line-through;font-size:13px">
                                {{ number_format((int)$product->selling_price, 0, ',', ' ') }} GNF
                            </div>
                            <div class="product-card-price" style="color:#DC2626">
                                {{ number_format((int)$product->discounted_price, 0, ',', ' ') }} GNF
                            </div>
                        @else
                            <div class="product-card-price">
                                {{ number_format((int)$product->selling_price, 0, ',', ' ') }} GNF
                            </div>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
        @if($products->hasPages())
            <div class="catalog-pagination">
                <p class="catalog-pagination-summary">
                    Affichage de {{ $products->firstItem() }} à {{ $products->lastItem() }}
                    sur {{ $products->total() }} résultats
                </p>
                {{ $products->onEachSide(1)->links('vendor.pagination.haidara') }}
            </div>
        @endif
    @else
        <div class="empty-products">
            <h3>Aucun produit disponible dans cette catégorie</h3>
            <p>Notre sélection sera bientôt enrichie.</p>
        </div>
    @endif
</section>
@endsection
