@extends('layouts.store')

@section('title', 'Nos produits — HAIDARAELECTRO')

@section('content')
<section class="section-container" style="padding-top:45px;padding-bottom:60px">
    <div class="section-heading">
        <div>
            <span class="section-eyebrow">NOTRE BOUTIQUE</span>
            <h2>Nos produits</h2>
            <p>Découvrez notre catalogue électronique.</p>
        </div>
    </div>

    <form action="{{ route('store.products') }}" method="GET" style="display:flex;gap:12px;flex-wrap:wrap;margin:25px 0">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Rechercher un produit..." style="padding:13px;border:1px solid #CBD5E1;border-radius:9px;flex:1;min-width:200px">
        <select name="category" style="padding:13px;border:1px solid #CBD5E1;border-radius:9px">
            <option value="">Toutes les catégories</option>
            @foreach($categories as $item)
                <option value="{{ $item->slug }}" @selected(request('category') === $item->slug)>{{ $item->name }}</option>
            @endforeach
        </select>
        <button class="btn-primary" type="submit">Rechercher</button>
    </form>

    @if($products->isNotEmpty())
        <div class="products-grid">
            @foreach($products as $product)
                <article class="product-card">
                    <div class="product-card-image">
                        <a href="{{ route('store.product', $product->slug) }}" style="display:block;">
                            @if($product->primaryImage)
                                <img src="{{ \Illuminate\Support\Facades\Storage::url($product->primaryImage->image_path) }}" alt="{{ $product->primaryImage->alt_text ?: $product->name }}" loading="lazy">
                            @else
                                <div class="product-image-placeholder"><span>📦</span></div>
                            @endif
                        </a>
                        @if($product->is_featured)
                            <span class="product-card-badge">À la une</span>
                        @endif
                    </div>
                    <div class="product-card-body">
                        <div class="product-card-meta">
                            @if($product->brand)<span>{{ $product->brand->name }}</span>@endif
                            @if($product->category)<span>{{ $product->category->name }}</span>@endif
                        </div>
                        <h3><a href="{{ route('store.product', $product->slug) }}" style="color:inherit;text-decoration:none;">{{ $product->name }}</a></h3>
                        @if($product->short_description)
                            <p class="product-card-description">{{ $product->short_description }}</p>
                        @endif
                        <div class="product-card-price">{{ number_format((int)$product->selling_price, 0, ',', ' ') }} GNF</div>
                    </div>
                </article>
            @endforeach
        </div>
        <div style="margin-top:30px">{{ $products->links() }}</div>
    @else
        <div class="empty-products">
            <div class="empty-products-icon">✦</div>
            <h3>Aucun produit trouvé</h3>
            <p>Essayez une autre recherche ou revenez bientôt.</p>
        </div>
    @endif
</section>
@endsection
