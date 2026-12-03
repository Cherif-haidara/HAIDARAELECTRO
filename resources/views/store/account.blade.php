@extends('layouts.store')

@section('title', 'Mon espace client — HAIDARAELECTRO')

@section('content')
@php
    $customer = auth()->user();

    $statusLabels = [
        'pending' => 'En attente',
        'confirmed' => 'Confirmée',
        'processing' => 'En préparation',
        'shipped' => 'Expédiée',
        'delivered' => 'Livrée',
        'cancelled' => 'Annulée',
    ];

    $initials = collect(explode(' ', trim($customer->name)))
        ->filter()
        ->take(2)
        ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->implode('');
@endphp

<section class="customer-portal">
    <div class="customer-welcome">
        <div class="customer-welcome-copy">
            <span class="customer-eyebrow">VOTRE ESPACE PERSONNEL</span>
            <h1>Bonjour, {{ $customer->name }} 👋</h1>
            <p>Bienvenue dans votre espace HAIDARAELECTRO. Retrouvez ici vos achats et vos informations personnelles.</p>
        </div>

        <div class="customer-avatar">{{ $initials ?: 'C' }}</div>
    </div>

    @if(session('success'))
        <div class="customer-alert">{{ session('success') }}</div>
    @endif

    <div class="customer-stat-grid">
        <article class="customer-stat-card">
            <span class="customer-stat-icon">▤</span>
            <span class="customer-stat-label">Toutes mes commandes</span>
            <strong>{{ $statistics['total'] }}</strong>
            <small>Depuis la création du compte</small>
        </article>

        <article class="customer-stat-card">
            <span class="customer-stat-icon amber">◷</span>
            <span class="customer-stat-label">En attente</span>
            <strong>{{ $statistics['pending'] }}</strong>
            <small>Commandes à confirmer</small>
        </article>

        <article class="customer-stat-card">
            <span class="customer-stat-icon blue">↗</span>
            <span class="customer-stat-label">En cours</span>
            <strong>{{ $statistics['in_progress'] }}</strong>
            <small>Préparation ou livraison</small>
        </article>

        <article class="customer-stat-card">
            <span class="customer-stat-icon green">✓</span>
            <span class="customer-stat-label">Livrées</span>
            <strong>{{ $statistics['delivered'] }}</strong>
            <small>Commandes réceptionnées</small>
        </article>
    </div>

    <div class="customer-content-grid">
        <section class="customer-panel customer-recent-panel">
            <div class="customer-panel-heading">
                <div>
                    <span class="customer-eyebrow">VOTRE ACTIVITÉ</span>
                    <h2>Commandes récentes</h2>
                </div>
                <a href="{{ route('store.orders.index') }}" class="customer-text-link">
                    Tout afficher →
                </a>
            </div>

            @forelse($orders as $order)
                <div class="customer-recent-order">
                    <div class="customer-order-symbol">▤</div>
                    <div class="customer-recent-info">
                        <strong>{{ $order->order_number }}</strong>
                        <span>{{ $order->created_at?->format('d/m/Y') }} · {{ $order->items_count }} article(s)</span>
                    </div>
                    <div class="customer-recent-total">
                        <strong>{{ number_format($order->grand_total, 0, ',', ' ') }} {{ $order->currency }}</strong>
                        <span class="customer-status status-{{ $order->status }}">
                            {{ $statusLabels[$order->status] ?? $order->status }}
                        </span>
                    </div>
                    <a href="{{ route('store.orders.show', $order->id) }}" class="customer-order-arrow" aria-label="Voir la commande">→</a>
                </div>
            @empty
                <div class="customer-empty-state">
                    <div class="customer-empty-icon">▤</div>
                    <h3>Vous n'avez pas encore de commande</h3>
                    <p>Vos prochains achats apparaîtront ici. Découvrez nos produits et profitez de notre sélection.</p>
                    <a href="{{ route('store.products') }}" class="customer-primary-button">Découvrir la boutique</a>
                </div>
            @endforelse
        </section>

        <aside class="customer-side-column">
            <section class="customer-panel">
                <div class="customer-panel-heading">
                    <div>
                        <span class="customer-eyebrow">PROFIL</span>
                        <h2>Mes informations</h2>
                    </div>
                    <span class="customer-profile-icon">♙</span>
                </div>

                <div class="customer-profile-field">
                    <span>Nom complet</span>
                    <strong>{{ $customer->name }}</strong>
                </div>
                <div class="customer-profile-field">
                    <span>Adresse e-mail</span>
                    <strong>{{ $customer->email }}</strong>
                </div>
            </section>

            <section class="customer-help-card">
                <span class="customer-help-icon">?</span>
                <h3>Besoin d'aide ?</h3>
                <p>Notre équipe est disponible pour vous accompagner concernant vos commandes et vos achats.</p>
                <a href="{{ route('store.contact') }}">Contacter le service client →</a>
            </section>
        </aside>
    </div>

    <div class="customer-bottom-actions">
        <a href="{{ route('store.products') }}" class="customer-secondary-button">← Continuer mes achats</a>
        <form method="POST" action="{{ route('store.logout') }}">
            @csrf
            <button type="submit" class="customer-logout-button">Se déconnecter</button>
        </form>
    </div>
</section>
@endsection
