<style>
.admin-global-nav {
    position: fixed;
    inset: 0 auto 0 0;
    z-index: 1000;
    display: flex;
    flex-direction: column;
    width: 250px;
    padding: 28px 18px;
    background: #101D3A;
    color: white;
    overflow-y: auto;
}

.admin-brand {
    padding: 0 12px 30px;
    color: white;
    font-size: 21px;
    font-weight: 900;
    text-decoration: none;
}

.admin-brand span { color: #60A5FA; }

.admin-nav-label {
    padding: 12px;
    color: #94A3B8;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 1.2px;
}

.admin-global-nav a {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 13px 14px;
    margin-bottom: 5px;
    border-radius: 9px;
    color: #CBD5E1;
    text-decoration: none;
    font-size: 14px;
    font-weight: 600;
    transition: .2s;
}

.admin-global-nav a:hover {
    background: #1E3A63;
    color: white;
}

.admin-global-nav a.active {
    background: #2563EB;
    color: white;
}

.admin-nav-spacer { flex: 1; min-height: 25px; }

.admin-global-nav .admin-store-link {
    border: 1px solid #334A70;
    color: #BFDBFE;
}

.admin-global-nav form { margin-top: 8px; }

.admin-global-nav button {
    width: 100%;
    padding: 12px;
    border: 1px solid #475569;
    border-radius: 9px;
    background: transparent;
    color: white;
    font-weight: 600;
    cursor: pointer;
}

.admin-global-nav button:hover {
    background: #334155;
}

@media (min-width: 769px) {
    body { padding-left: 250px !important; }
}

@media (max-width: 768px) {
    .admin-global-nav {
        position: relative;
        width: 100%;
        padding: 15px;
    }

    .admin-brand { padding: 5px 10px 15px; }

    .admin-global-nav a { padding: 10px; }

    .admin-nav-spacer { display: none; }
}
</style>

<nav class="admin-global-nav" aria-label="Navigation administrative">
    <a href="{{ route('admin.dashboard') }}" class="admin-brand">
        HAIDARA<span>ELECTRO</span>
    </a>

    <div class="admin-nav-label">ESPACE ADMINISTRATION</div>

    <a href="{{ route('admin.dashboard') }}"
       class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <span>▦</span> Tableau de bord
    </a>

    <a href="{{ route('admin.products.index') }}"
       class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
        <span>▣</span> Produits
    </a>

    <a href="{{ route('admin.orders.index') }}"
       class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
        <span>▤</span> Commandes
    </a>

    <a href="{{ route('admin.payments.index') }}"
       class="{{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">
        <span>₣</span> Paiements
    </a>

    <a href="{{ route('admin.deliveries.index') }}"
       class="{{ request()->routeIs('admin.deliveries.*') ? 'active' : '' }}">
        <span>➤</span> Livraisons
    </a>

    <a href="{{ route('admin.stock.index') }}"
       class="{{ request()->routeIs('admin.stock.*') ? 'active' : '' }}">
        <span>▥</span> Gestion du stock
    </a>

    <a href="{{ route('admin.categories.index') }}"
       class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
        <span>▤</span> Catégories
    </a>

    <a href="{{ route('admin.brands.index') }}"
       class="{{ request()->routeIs('admin.brands.*') ? 'active' : '' }}">
        <span>◇</span> Marques
    </a>

    <div class="admin-nav-spacer"></div>

    <a href="{{ route('home') }}" class="admin-store-link">
        Voir la boutique ↗
    </a>

    <form method="POST" action="{{ route('admin.logout') }}">
        @csrf
        <button type="submit">Déconnexion</button>
    </form>
</nav>
