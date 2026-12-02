
@extends('layouts.store')

@section('title', 'HAIDARAELECTRO — Boutique électronique en Guinée')
@section('description', 'Découvrez notre sélection de smartphones, ordinateurs, accessoires et équipements électroniques.')

@section('content')

<section class="hero-section" id="promotions">
    <div class="hero-content">
        <span class="hero-tag">BIENVENUE CHEZ HAIDARAELECTRO</span>

        <h1>La technologie<br>à votre <span>portée.</span></h1>

        <p>
            Découvrez les meilleurs équipements électroniques
            et profitez d'une expérience d'achat simple et sécurisée.
        </p>

        <div class="hero-buttons">
            <a href="{{ route('store.products') }}" class="btn-primary">Découvrir nos produits</a>
            <a href="{{ route('store.categories') }}" class="btn-secondary">Explorer les catégories</a>
        </div>

        <div class="hero-benefits">
            <div>
                <strong>🇬🇳</strong>
                <span>Livraison nationale</span>
            </div>
            <div>
                <strong>✓</strong>
                <span>Paiement sécurisé</span>
            </div>
        </div>
    </div>

    <div class="hero-visual">
        <div class="hero-glow"></div>
        <div class="hero-circle"></div>
        <div class="hero-device">
            <div class="device-screen">
                <div class="device-camera"></div>
                <div class="device-wallpaper"></div>
            </div>
        </div>
        <div class="floating-card">
            <span>✦</span>
            <div>
                <strong>High Tech</strong>
                <small>Nouvelle génération</small>
            </div>
        </div>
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
        $categoryPresentation = [
            'smartphones-telephonie' => [
                'icon' => '📱',
                'class' => 'category-blue',
            ],
            'ordinateurs-informatique' => [
                'icon' => '💻',
                'class' => 'category-purple',
            ],
            'accessoires-electroniques' => [
                'icon' => '🎧',
                'class' => 'category-orange',
            ],
            'televiseurs-multimedia' => [
                'icon' => '📺',
                'class' => 'category-green',
            ],
            'electromenager' => [
                'icon' => '🏠',
                'class' => 'category-teal',
            ],
        ];
    @endphp

    <div class="categories-grid">
        @forelse ($categories as $category)
            @php
                $presentation = $categoryPresentation[$category->slug] ?? [
                    'icon' => '🛍️',
                    'class' => 'category-blue',
                ];

                $subcategories = $category->children;
            @endphp

            <a
                href="{{ route('store.category', $category->slug) }}"
                class="category-card {{ $presentation['class'] }}"
                aria-label="Explorer {{ $category->name }}"
            >
                <span class="category-icon">{{ $presentation['icon'] }}</span>

                <h3>{{ $category->name }}</h3>

                @if ($subcategories->isNotEmpty())
                    <p class="category-subcategories">
                        {{ $subcategories->take(3)->pluck('name')->implode(' · ') }}

                        @if ($subcategories->count() > 3)
                            <strong>+{{ $subcategories->count() - 3 }}</strong>
                        @endif
                    </p>
                @endif

                <span>Explorer →</span>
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
