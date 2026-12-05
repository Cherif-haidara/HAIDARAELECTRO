@extends('layouts.store')

@section('title', 'Mes commandes — HAIDARAELECTRO')

@section('content')
@php
    $statusLabels = [
        'pending' => 'En attente',
        'awaiting_shipping_fee' => 'Frais de livraison à calculer',
        'awaiting_customer_confirmation' => 'En attente de votre réponse',
        'confirmed' => 'Confirmée',
        'processing' => 'En préparation',
        'shipped' => 'Expédiée',
        'delivered' => 'Livrée',
        'cancelled' => 'Annulée',
    ];
@endphp

<section class="customer-portal customer-orders-page">
    <div class="customer-page-heading">
        <div>
            <a href="{{ route('store.account') }}" class="customer-breadcrumb">Mon compte <span>/</span> Mes commandes</a>
            <span class="customer-eyebrow">SUIVI DE VOS ACHATS</span>
            <h1>Mes commandes</h1>
            <p>Consultez vos achats, vos paiements et l'évolution de vos livraisons.</p>
        </div>
        <a href="{{ route('store.products') }}" class="customer-primary-button">Continuer mes achats</a>
    </div>

    <div class="customer-stat-grid">
        <article class="customer-stat-card">
            <span class="customer-stat-icon">▤</span>
            <span class="customer-stat-label">Total des commandes</span>
            <strong>{{ $statistics['total'] }}</strong>
            <small>Toutes périodes</small>
        </article>
        <article class="customer-stat-card">
            <span class="customer-stat-icon amber">◷</span>
            <span class="customer-stat-label">En attente</span>
            <strong>{{ $statistics['pending'] }}</strong>
            <small>À confirmer</small>
        </article>
        <article class="customer-stat-card">
            <span class="customer-stat-icon amber">⌛</span>
            <span class="customer-stat-label">Frais à calculer</span>
            <strong>{{ $statistics['awaiting_shipping_fee'] }}</strong>
            <small>Devis de livraison en préparation</small>
        </article>
        <article class="customer-stat-card">
            <span class="customer-stat-icon amber">◷</span>
            <span class="customer-stat-label">Devis à valider</span>
            <strong>{{ $statistics['awaiting_customer_confirmation'] }}</strong>
            <small>Votre réponse est attendue</small>
        </article>
        <article class="customer-stat-card">
            <span class="customer-stat-icon blue">↗</span>
            <span class="customer-stat-label">En cours</span>
            <strong>{{ $statistics['processing'] }}</strong>
            <small>Traitement ou expédition</small>
        </article>
        <article class="customer-stat-card">
            <span class="customer-stat-icon green">✓</span>
            <span class="customer-stat-label">Livrées</span>
            <strong>{{ $statistics['delivered'] }}</strong>
            <small>Réceptionnées</small>
        </article>
    </div>

    <section class="customer-panel customer-orders-panel">
        <div class="customer-panel-heading">
            <div>
                <span class="customer-eyebrow">HISTORIQUE</span>
                <h2>Historique de mes achats</h2>
            </div>
            <span class="customer-results-count">{{ $orders->total() }} commande(s)</span>
        </div>

        <form method="GET" action="{{ route('store.orders.index') }}" class="customer-filter">
            <label for="status">Statut de la commande</label>
            <select name="status" id="status">
                <option value="">Tous les statuts</option>
                @foreach($statusLabels as $value => $label)
                    <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="customer-primary-button">Appliquer le filtre</button>
            @if(request()->filled('status'))
                <a href="{{ route('store.orders.index') }}" class="customer-reset-filter">Effacer</a>
            @endif
        </form>

        @forelse($orders as $order)
            <article class="customer-order-row">
                <div class="customer-order-main">
                    <div class="customer-order-symbol">▤</div>
                    <div>
                        <strong>{{ $order->order_number }}</strong>
                        <span>Commande du {{ $order->created_at?->format('d/m/Y à H:i') }}</span>
                    </div>
                </div>
                <div class="customer-order-meta">
                    <span>Articles</span>
                    <strong>{{ $order->items_count }}</strong>
                </div>
                <div class="customer-order-meta">
                    <span>Montant total</span>
                    <strong>{{ number_format($order->grand_total, 0, ',', ' ') }} {{ $order->currency }}</strong>
                </div>
                <div class="customer-order-status">
                    <span class="customer-status status-{{ $order->status }}">
                        {{ $statusLabels[$order->status] ?? $order->status }}
                    </span>
                </div>
                <a href="{{ route('store.orders.show', $order->id) }}" class="customer-order-detail-link">
                    Détails <span>→</span>
                </a>
            </article>
        @empty
            <div class="customer-empty-state customer-orders-empty">
                <div class="customer-empty-icon">▤</div>
                <h3>Aucune commande trouvée</h3>
                <p>
                    @if(request()->filled('status'))
                        Aucune commande ne correspond au statut sélectionné.
                    @else
                        Vous n'avez pas encore effectué d'achat avec ce compte client.
                    @endif
                </p>
                <a href="{{ route('store.products') }}" class="customer-primary-button">Explorer les produits</a>
            </div>
        @endforelse

        @if($orders->hasPages())
            <div class="customer-pagination">{{ $orders->links() }}</div>
        @endif
    </section>
</section>
@endsection
