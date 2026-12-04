
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'HAIDARAELECTRO — Votre boutique électronique')</title>
    <meta name="description" content="@yield('description', 'Découvrez les meilleurs produits électroniques en Guinée avec HAIDARAELECTRO.')">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    <div class="store-announcement">
        <div class="announcement-track">
            <div class="announcement-content">
                <span>LIVRAISON NATIONALE EN GUINÉE</span>
                <span class="announcement-separator">✦</span>
                <span>UNE EXPÉRIENCE D'ACHAT SIMPLE ET SÉCURISÉE</span>
                <span class="announcement-separator">✦</span>
            </div>
            <div class="announcement-content" aria-hidden="true">
                <span>LIVRAISON NATIONALE EN GUINÉE</span>
                <span class="announcement-separator">✦</span>
                <span>UNE EXPÉRIENCE D'ACHAT SIMPLE ET SÉCURISÉE</span>
                <span class="announcement-separator">✦</span>
            </div>
        </div>
    </div>

    <header class="store-header">
        <div class="store-header-inner">

            <a href="{{ route('home') }}" class="store-logo" aria-label="Accueil HAIDARAELECTRO">
                <img src="{{ asset('images/haidara-electro-logo.png') }}"
                     alt="HAIDARAELECTRO - La technologie qui simplifie votre vie."
                     class="store-logo-image">
            </a>

            <nav class="store-navigation" aria-label="Navigation principale">
                <div class="store-navigation-inner">
                    <a href="{{ url('/boutique') }}"
                       class="nav-link {{ request()->is('boutique') ? 'active' : '' }}">
                        ACCUEIL
                    </a>

                    <a href="{{ route('store.products') }}"
                       class="nav-link {{ request()->routeIs('store.products', 'store.product') ? 'active' : '' }}">
                        SHOP
                    </a>

                    <a href="{{ route('store.categories') }}"
                       class="nav-link {{ request()->routeIs('store.categories', 'store.category') ? 'active' : '' }}">
                        CATÉGORIES
                    </a>

                    <a href="{{ route('store.products') }}" class="nav-link">
                        NOUVEAUTÉS
                    </a>

                    <a href="{{ route('home') }}#produits" class="nav-link">
                        MEILLEURES VENTES
                    </a>

                    <a href="{{ route('store.promotions') }}"
                       class="nav-link {{ request()->routeIs('store.promotions') ? 'active' : '' }}">
                        PROMOTIONS
                    </a>

                    <a href="{{ route('store.contact') }}"
                       class="nav-link {{ request()->routeIs('store.contact') ? 'active' : '' }}">
                        CONTACTEZ-NOUS
                    </a>
                </div>
            </nav>

            <div class="store-header-actions">

                <form class="store-search" action="{{ route('store.products') }}" method="GET">
                    <input
                        type="search"
                        name="q"
                        placeholder="Rechercher..."
                        aria-label="Rechercher un produit"
                    >
                    <button type="submit" aria-label="Rechercher">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="7"></circle>
                            <path d="m16 16 4 4"></path>
                        </svg>
                    </button>
                </form>

                @auth
                    @if (auth()->user()->is_admin)
                        <a href="{{ route('admin.dashboard') }}" class="header-action admin-header-link">
                            Administration
                        </a>
                    @endif
                @endauth

                <a href="{{ route('store.account') }}" class="header-action" aria-label="Mon compte">
                    <span class="action-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                            <path d="M20 21a8 8 0 0 0-16 0"></path>
                            <circle cx="12" cy="8" r="4"></circle>
                        </svg>
                    </span>
                </a>

                <a href="{{ route('store.cart') }}" class="header-action cart-action" aria-label="Panier">
                    <span class="action-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                            <path d="M3 3h2l2.4 12.2a2 2 0 0 0 2 1.6h8.8a2 2 0 0 0 2-1.6L22 7H6"></path>
                            <circle cx="10" cy="21" r="1"></circle>
                            <circle cx="18" cy="21" r="1"></circle>
                        </svg>
                    </span>
                    <span class="cart-count">{{ collect(session('cart', []))->sum() }}</span>
                </a>
            </div>

            <button class="mobile-menu-toggle" type="button"
                    aria-label="Ouvrir le menu" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>
        </div>

        <div class="mobile-navigation">
            @auth
                @if (auth()->user()->is_admin)
                    <a href="{{ route('admin.dashboard') }}">Administration</a>
                @endif
            @endauth
            <a href="{{ route('store.products') }}">SHOP</a>
            <a href="{{ route('store.categories') }}">CATÉGORIES</a>
            <a href="{{ route('store.products') }}">NOUVEAUTÉS</a>
            <a href="{{ route('home') }}#produits">MEILLEURES VENTES</a>
            <a href="{{ route('store.promotions') }}">PROMOTIONS</a>
            <a href="{{ route('store.contact') }}">SUPPORT</a>
            <a href="{{ route('store.account') }}">MON COMPTE</a>
            <a href="{{ route('store.cart') }}">MON PANIER</a>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="store-footer" id="contact">
        <div class="footer-inner">
            <div class="footer-brand">
                <a href="{{ url('/') }}" class="store-logo footer-logo">
                    <img src="{{ asset('images/haidara-electro-footer.png') }}"
                         alt="HAIDARAELECTRO - La technologie qui simplifie votre vie."
                         class="store-logo-image footer-logo-image">
                </a>
            </div>

            <div class="footer-column">
                <h3>Boutique</h3>
                <a href="{{ route('store.categories') }}">Nos catégories</a>
                <a href="{{ route('store.products') }}">Nos produits</a>
                <a href="{{ route('store.promotions') }}">Promotions</a>
            </div>

            <div class="footer-column">
                <h3>Informations</h3>
                <a href="{{ route('home') }}">À propos</a>
                <a href="{{ route('store.contact') }}">Livraison</a>
                <a href="{{ route('store.contact') }}">Conditions générales</a>
            </div>

            <div class="footer-column">
                <h3>Service client</h3>
                <a href="{{ route('store.contact') }}">Nous contacter</a>
                <a href="{{ route('store.help') }}">Aide et assistance</a>
            </div>
        </div>

        <div class="footer-bottom">
            <p>© {{ date('Y') }} HAIDARAELECTRO. Tous droits réservés.</p>
            <span>Conçu pour la Guinée 🇬🇳</span>
            <span class="footer-signature">
                Développé par <strong>BENNA DIGITAL</strong>
            </span>
        </div>
    </footer>
</body>
</html>
