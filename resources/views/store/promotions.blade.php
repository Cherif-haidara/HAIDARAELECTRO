@extends('layouts.store')

@section('title', 'Promotions — HAIDARAELECTRO')

@section('content')
<section class="section-container promo-page">

    <div class="promo-hero">
        <div class="promo-hero-content">
            <span class="promo-eyebrow">LES OFFRES HAIDARAELECTRO</span>
            <h1>Les bonnes affaires<br>commencent ici.</h1>
            <p>
    Profitez de nos <strong class="promo-highlight">offres spéciales</strong>
    sur une sélection de produits.
    La technologie au <strong class="promo-highlight">meilleur prix</strong>,
    partout en Guinée.
</p>
            <a href="{{ route('store.products') }}" class="promo-hero-button">
                Explorer la boutique <span aria-hidden="true">→</span>
            </a>
        </div>
        <div class="promo-hero-decoration" aria-hidden="true">
            <span>%</span>
        </div>
    </div>

    <div class="promo-section-heading">
        <div>
            <span class="section-eyebrow">OFFRES DU MOMENT</span>
            <h2>Nos promotions</h2>
            <p>Découvrez les produits actuellement en promotion.</p>
        </div>
        @if($products->total() > 0)
            <span class="promo-count">{{ $products->total() }} offre(s)</span>
        @endif
    </div>

    @if($products->isNotEmpty())
        <div class="promo-grid">
            @foreach($products as $product)
                @php
                    $discountPercent = $product->selling_price > 0
                        ? round(($product->discount_amount / $product->selling_price) * 100)
                        : 0;
                @endphp

                <article class="promo-card">
                    <a href="{{ route('store.product', $product->slug) }}" class="promo-card-image">
                        @if($product->primaryImage)
                            <img
                                src="{{ \Illuminate\Support\Facades\Storage::url($product->primaryImage->image_path) }}"
                                alt="{{ $product->primaryImage->alt_text ?: $product->name }}"
                                loading="lazy"
                            >
                        @else
                            <div class="promo-image-placeholder">📦</div>
                        @endif

                        <span class="promo-discount-badge">
                            -{{ $discountPercent }}%
                        </span>
                    </a>

                    <div class="promo-card-content">
                        <div class="promo-card-meta">
                            @if($product->brand)
                                <span>{{ $product->brand->name }}</span>
                            @endif
                            @if($product->category)
                                <span>{{ $product->category->name }}</span>
                            @endif
                        </div>

                        <h3>
                            <a href="{{ route('store.product', $product->slug) }}">
                                {{ $product->name }}
                            </a>
                        </h3>

                        <div class="promo-prices">
                            <span class="promo-old-price">
                                {{ number_format((int) $product->selling_price, 0, ',', ' ') }} GNF
                            </span>
                            <strong class="promo-new-price">
                                {{ number_format((int) $product->discounted_price, 0, ',', ' ') }} GNF
                            </strong>
                        </div>

                        <div class="promo-savings">
                            <span>Votre économie</span>
                            <strong>
                                {{ number_format((int) $product->discount_amount, 0, ',', ' ') }} GNF
                            </strong>
                        </div>

                        @if($product->promotion?->ends_at)
                            <p class="promo-end-date">
                                Offre valable jusqu'au {{ $product->promotion->ends_at->format('d/m/Y') }}
                            </p>
                        @endif

                        <a href="{{ route('store.product', $product->slug) }}" class="promo-product-button">
                            Découvrir le produit <span aria-hidden="true">→</span>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>

        @if($products->hasPages())
            <p class="catalog-pagination-summary">
                Affichage de {{ $products->firstItem() }} à {{ $products->lastItem() }}
                sur {{ $products->total() }} résultats
            </p>
            <div class="promo-pagination">
                {{ $products->onEachSide(1)->links('vendor.pagination.haidara') }}
            </div>
        @endif
    @else
        <div class="promo-empty">
            <div class="promo-empty-icon">%</div>
            <h3>Aucune promotion pour le moment</h3>
            <p>Nos prochaines offres spéciales seront bientôt disponibles. Revenez découvrir nos nouveautés !</p>
            <a href="{{ route('store.products') }}" class="btn-primary">Découvrir nos produits</a>
        </div>
    @endif

</section>
@endsection
