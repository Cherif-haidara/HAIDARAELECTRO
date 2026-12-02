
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
        Livraison nationale en Guinée
    </div>

    <header class="store-header">
        <div class="store-header-inner">

            <a href="{{ route('home') }}" class="store-logo">
                <span class="logo-mark">H</span>
                <span class="logo-name">HAIDARA<span>ELECTRO</span></span>
            </a>

            <form class="store-search" action="{{ route('store.products') }}" method="GET">
                <input
                    type="search"
                    name="q"
                    placeholder="Rechercher un produit..."
                    aria-label="Rechercher un produit"
                >
                <button type="submit" aria-label="Rechercher">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="7"></circle>
                        <path d="m16 16 4 4"></path>
                    </svg>
                </button>
            </form>

            <div class="store-header-actions">
                @auth
                    @if (auth()->user()->is_admin)
                        <a href="{{ route('admin.dashboard') }}" class="header-action">
                            <span>Administration</span>
                        </a>
                    @endif
                @endauth

                <a href="{{ route('store.account') }}" class="header-action">
                    <span class="action-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                            <path d="M20 21a8 8 0 0 0-16 0"></path>
                            <circle cx="12" cy="8" r="4"></circle>
                        </svg>
                    </span>
                    <span>Mon compte</span>
                </a>

                <a href="{{ route('store.cart') }}" class="header-action cart-action">
                    <span class="action-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                            <path d="M3 3h2l2.4 12.2a2 2 0 0 0 2 1.6h8.8a2 2 0 0 0 2-1.6L22 7H6"></path>
                            <circle cx="10" cy="21" r="1"></circle>
                            <circle cx="18" cy="21" r="1"></circle>
                        </svg>
                    </span>
                    <span>Panier</span>
                    <span class="cart-count">0</span>
                </a>
            </div>

            <button class="mobile-menu-toggle" type="button" aria-label="Ouvrir le menu" aria-expanded="false">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>

        <nav class="store-navigation">
            <div class="store-navigation-inner">
                <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Accueil</a>
                <a href="{{ route('store.categories') }}" class="nav-link {{ request()->routeIs('store.categories', 'store.category') ? 'active' : '' }}">Catégories</a>
                <a href="{{ route('store.products') }}" class="nav-link {{ request()->routeIs('store.products') ? 'active' : '' }}">Nos produits</a>
                <a href="{{ route('store.promotions') }}" class="nav-link {{ request()->routeIs('store.promotions') ? 'active' : '' }}">Promotions</a>
                <a href="{{ route('store.contact') }}" class="nav-link {{ request()->routeIs('store.contact') ? 'active' : '' }}">Contact</a>
            </div>
        </nav>

        <div class="mobile-navigation">
            @auth
                @if (auth()->user()->is_admin)
                    <a href="{{ route('admin.dashboard') }}">Tableau de bord</a>
                @endif
            @endauth

            <a href="{{ route('home') }}">Accueil</a>
            <a href="{{ route('store.categories') }}">Catégories</a>
            <a href="{{ route('store.products') }}">Nos produits</a>
            <a href="{{ route('store.promotions') }}">Promotions</a>
            <a href="{{ route('store.contact') }}">Contact</a>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="store-footer" id="contact">
        <div class="footer-inner">
            <div class="footer-brand">
                <a href="{{ url('/') }}" class="store-logo footer-logo">
                    <span class="logo-mark">H</span>
                    <span class="logo-name">HAIDARA<span>ELECTRO</span></span>
                </a>
                <p>La technologie à votre portée.</p>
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
                <a href="{{ route('store.contact') }}">Aide et assistance</a>
            </div>
        </div>

        <div class="footer-bottom">
            <p>© {{ date('Y') }} HAIDARAELECTRO. Tous droits réservés.</p>
            <span>Conçu pour la Guinée 🇬🇳</span>
        </div>
    </footer>
</body>
</html>
