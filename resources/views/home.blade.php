
@extends('layouts.store')

@section('title', 'HAIDARAELECTRO — Boutique électronique en Guinée')
@section('description', 'Découvrez notre sélection de smartphones, ordinateurs, accessoires et équipements électroniques.')

@section('content')

<section class="hero-section" id="promotions">
    <div class="hero-content">

        <span class="hero-tag">HAIDARA ELECTRO</span>

        <h1>
            La technologie au service<br>
            de votre quotidien.
        </h1>

        <p>
            <strong>Découvrez smartphones, ordinateurs, accessoires et électroménager au meilleur de vos besoins.</strong>
        </p>

        <p>
            Profitez d’un achat simple et pratique,
            avec livraison partout en Guinée.
        </p>

        <p class="hero-tagline">
            <strong>La technologie qui simplifie votre vie.</strong>
        </p>

        <div class="hero-buttons">
            <a href="{{ route('store.products') }}" class="btn-primary">
                Découvrir nos produits <span aria-hidden="true">→</span>
            </a>
            <a href="{{ route('store.categories') }}" class="btn-secondary">
                Explorer les catégories
            </a>
        </div>
    </div>

    <div class="hero-visual" aria-label="Casque audio premium">
        <div class="hero-image-glow"></div>
        <img
            src="{{ asset('images/headphones-hero.jpg') }}"
            alt="Casque audio sans fil noir sur fond sombre avec éclairage bleu"
            fetchpriority="high"
        >
    </div>
</section>

<section class="trust-section">
    <div class="trust-item">
        <span>🚚</span>
        <div>
            <strong>Livraison nationale</strong>
            <small>Partout en Guinée</small>
        </div>
    </div>

    <div class="trust-item">
        <span>🔒</span>
        <div>
            <strong>Paiement sécurisé</strong>
            <small>Transactions protégées</small>
        </div>
    </div>

    <div class="trust-item">
        <span>💳</span>
        <div>
            <strong>Paiement flexible</strong>
            <small>En ligne ou à la livraison</small>
        </div>
    </div>

    <div class="trust-item">
        <span>🎧</span>
        <div>
            <strong>Service client</strong>
            <small>À votre écoute</small>
        </div>
    </div>
</section>

<section class="categories-section section-container" id="categories">
    <div class="section-heading">
        <div>
            <span class="section-eyebrow">EXPLOREZ NOTRE UNIVERS</span>
            <h2>Nos catégories</h2>
            <p>Tout ce qu'il vous faut, au même endroit.</p>
        </div>
        <a href="{{ route('store.products') }}" class="text-link">Voir tout <span>→</span></a>
    </div>


    @php
        $categoryOrder = [
            'smartphones-telephonie' => 1,
            'ordinateurs-informatique' => 2,
            'accessoires-electroniques' => 3,
            'televiseurs-multimedia' => 4,
            'electromenager' => 5,
            'gadgets-electroniques' => 6,
        ];

        $categoryIcons = [
            'smartphones-telephonie' => '📱',
            'ordinateurs-informatique' => '💻',
            'accessoires-electroniques' => '🎧',
            'televiseurs-multimedia' => '▣',
            'electromenager' => '▤',
            'gadgets-electroniques' => '◆',
        ];

        $orderedCategories = $categories
            ->sortBy(fn ($category) => $categoryOrder[$category->slug] ?? 99)
            ->values();
    @endphp

    <div class="home-categories-grid">
        @forelse ($orderedCategories as $category)
            <a
                href="{{ route('store.category', $category->slug) }}"
                class="home-category-tile"
                aria-label="Explorer {{ $category->name }}"
            >
                <div class="home-category-image">
                    @if ($category->image)
                        <img
                            src="{{ asset('storage/' . $category->image) }}"
                            alt="{{ $category->name }}"
                            loading="lazy"
                        >
                    @endif
                </div>

                <div class="home-category-info">
                    <span class="home-category-icon">
                        {{ $categoryIcons[$category->slug] ?? '◆' }}
                    </span>

                    <span class="home-category-text">
                        <strong>{{ $category->name }}</strong>
                        <small>
                            {{ $category->children->count() }}
                            sous-catégories
                        </small>
                    </span>

                    <span class="home-category-arrow">→</span>
                </div>
            </a>
        @empty
            <p>Aucune catégorie disponible pour le moment.</p>
        @endforelse
    </div>
</section>

<section class="products-section section-container" id="produits">
    <div class="section-heading">
        <div>
            <span class="section-eyebrow">NOTRE SÉLECTION</span>
            <h2>Produits populaires</h2>
            <p>Découvrez notre sélection d'équipements électroniques.</p>
        </div>
    </div>

    @if ($products->isNotEmpty())
        <div class="products-grid">
            @foreach ($products as $product)
                <article class="product-card">
                    <div class="product-card-image">
                        <a href="{{ route('store.product', $product->slug) }}" style="display:block;">
                            @if ($product->primaryImage)
                                <img
                                    src="{{ \Illuminate\Support\Facades\Storage::url($product->primaryImage->image_path) }}"
                                    alt="{{ $product->primaryImage->alt_text ?: $product->name }}"
                                    loading="lazy"
                                >
                            @else
                                <div class="product-image-placeholder">
                                    <span>📦</span>
                                </div>
                            @endif
                        </a>

                        @if ($product->is_featured)
                            <span class="product-card-badge">À la une</span>
                        @endif
                    </div>

                    <div class="product-card-body">
                        @if ($product->brand || $product->category)
                            <div class="product-card-meta">
                                @if ($product->brand)
                                    <span>{{ $product->brand->name }}</span>
                                @endif

                                @if ($product->category)
                                    <span>{{ $product->category->name }}</span>
                                @endif
                            </div>
                        @endif

                        <h3><a href="{{ route('store.product', $product->slug) }}" style="color:inherit;text-decoration:none;">{{ $product->name }}</a></h3>

                        @if ($product->short_description)
                            <p class="product-card-description">
                                {{ $product->short_description }}
                            </p>
                        @endif

                        <div class="product-card-price">
                            {{ number_format((int) $product->selling_price, 0, ',', ' ') }} GNF
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @else
        <div class="empty-products">
            <div class="empty-products-icon">✦</div>
            <h3>Notre catalogue se prépare</h3>
            <p>Nos produits seront bientôt disponibles dans la boutique.</p>
        </div>
    @endif
</section>

<section class="newsletter-section">
    <div>
        <span class="section-eyebrow">RESTEZ CONNECTÉ</span>
        <h2>La technologie évolue.<br>Ne manquez rien.</h2>
        <p>Retrouvez prochainement nos nouveautés et offres spéciales.</p>
    </div>
    <a href="{{ route('store.contact') }}" class="btn-primary">Nous contacter</a>
</section>

@endsection
