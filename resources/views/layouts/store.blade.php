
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
                <a href="{{ route('store.about') }}">À propos</a>
                <a href="{{ route('store.delivery') }}">Livraison</a>
                <a href="{{ route('store.terms') }}">Conditions générales</a>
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

    <!-- WHATSAPP FLOTTANT HAIDARAELECTRO -->
    <details class="floating-whatsapp">
        <summary aria-label="Contacter HAIDARAELECTRO sur WhatsApp">
            <svg viewBox="0 0 32 32" aria-hidden="true">
                <path fill="currentColor" d="M16 3C8.83 3 3 8.75 3 15.83c0 2.5.74 4.93 2.13 7L3.5 29l6.35-1.66A13.1 13.1 0 0 0 16 28.67c7.17 0 13-5.75 13-12.84C29 8.75 23.17 3 16 3zm0 23.5c-1.93 0-3.82-.52-5.45-1.51l-.39-.23-3.77.98 1.01-3.65-.25-.4a10.5 10.5 0 0 1-1.62-5.86C5.53 10 10.22 5.4 16 5.4S26.47 10 26.47 15.83 21.78 26.5 16 26.5zm5.76-7.85c-.32-.16-1.88-.92-2.17-1.02-.29-.1-.5-.16-.71.16-.21.31-.82 1.02-1 1.23-.19.21-.37.24-.69.08-.32-.16-1.35-.49-2.57-1.55-.95-.82-1.59-1.83-1.77-2.14-.18-.31-.02-.48.14-.64.14-.14.32-.37.48-.55.16-.19.21-.32.32-.53.1-.21.05-.4-.03-.55-.08-.16-.71-1.69-.97-2.31-.25-.6-.51-.52-.7-.53h-.6c-.21 0-.55.08-.84.4-.29.31-1.1 1.07-1.1 2.6s1.13 3.02 1.29 3.23c.16.21 2.22 3.35 5.38 4.7.75.32 1.34.52 1.8.67.76.24 1.45.2 2 .12.61-.09 1.88-.76 2.14-1.5.26-.73.26-1.36.18-1.5-.08-.13-.29-.21-.61-.37z"/>
            </svg>
            <span>WhatsApp</span>
        </summary>

        <div class="floating-whatsapp-menu">
            <strong>Contactez notre équipe</strong>
            <a href="https://wa.me/224621271027" target="_blank" rel="noopener noreferrer">
                🇬🇳 WhatsApp Guinée
                <small>+224 621 27 10 27</small>
            </a>
            <a href="https://wa.me/21658814437" target="_blank" rel="noopener noreferrer">
                🇹🇳 WhatsApp Tunisie
                <small>+216 58 814 437</small>
            </a>
        </div>
    </details>
</body>
</html>
