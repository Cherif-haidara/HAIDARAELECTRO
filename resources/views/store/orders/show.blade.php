@extends('layouts.store')

@section('title', 'Détail de la commande — HAIDARAELECTRO')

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

    $paymentLabels = [
        'pending' => 'En attente',
        'processing' => 'En cours',
        'paid' => 'Payé',
        'failed' => 'Échoué',
        'cancelled' => 'Annulé',
        'refunded' => 'Remboursé',
        'partially_refunded' => 'Partiellement remboursé',
    ];

    $deliveryLabels = [
        'pending' => 'En attente',
        'preparing' => 'En préparation',
        'picked_up' => 'Pris en charge',
        'in_transit' => 'En transit',
        'delivered' => 'Livré',
        'failed' => 'Échec de livraison',
        'returned' => 'Retourné',
        'cancelled' => 'Annulé',
    ];
@endphp

<section class="section-container order-detail-page">
    <a href="{{ route('store.orders.index') }}" class="detail-back">← Retour à mes commandes</a>

    <div class="detail-heading">
        <div>
            <span class="section-eyebrow">SUIVI DE COMMANDE</span>
            <h1>{{ $order->order_number }}</h1>
            <p>Passée le {{ $order->created_at?->format('d/m/Y à H:i') }}</p>
        </div>
        <span class="order-status status-{{ $order->status }}">
            {{ $statusLabels[$order->status] ?? $order->status }}
        </span>
    </div>

    <div class="document-download">
        <a href="{{ route('store.orders.document', $order->id) }}" class="document-download-button">
            <span>↓</span>
            {{ $order->payment_status === 'paid' && (float) $order->amount_paid >= (float) $order->grand_total
                ? 'Télécharger ma facture PDF'
                : 'Télécharger mon bon de commande PDF' }}
        </a>
    </div>

    <div class="detail-grid">
        <div class="detail-main">
            <section class="detail-card">
                <h2>Articles commandés</h2>
                @foreach($order->items as $item)
                    @php
                        $promotionSnapshot = $item->product_options['promotion'] ?? null;
                    @endphp

                    <div class="detail-product">
                        <div class="detail-product-information">
                            <strong>{{ $item->product_name }}</strong>

                            @if($item->product_sku)
                                <span>Référence : {{ $item->product_sku }}</span>
                            @endif

                            <span>Quantité : {{ $item->quantity }}</span>

                            @if($promotionSnapshot && $item->discount_amount > 0)
                                <span class="detail-promotion-label">PROMOTION APPLIQUÉE</span>
                                <span class="detail-promotion-saving">
                                    Économie :
                                    {{ number_format($item->discount_amount, 0, ',', ' ') }}
                                    {{ $order->currency }}
                                </span>
                            @endif
                        </div>

                        <div class="detail-product-pricing">
                            @if($promotionSnapshot && $item->discount_amount > 0)
                                <span class="detail-product-old-price">
                                    {{ number_format($item->line_subtotal, 0, ',', ' ') }}
                                    {{ $order->currency }}
                                </span>
                            @endif

                            <strong>
                                {{ number_format($item->line_total, 0, ',', ' ') }}
                                {{ $order->currency }}
                            </strong>
                        </div>
                    </div>
                @endforeach

                <div class="detail-totals">
                    <div><span>Sous-total</span><strong>{{ number_format($order->items_subtotal, 0, ',', ' ') }} {{ $order->currency }}</strong></div>
                    @if($order->discount_total > 0)
                        <div><span>Réduction</span><strong>- {{ number_format($order->discount_total, 0, ',', ' ') }} {{ $order->currency }}</strong></div>
                    @endif
                    <div>
                        <span>Livraison</span>
                        <strong>
                            @if($order->status === 'awaiting_shipping_fee')
                                À déterminer
                            @else
                                {{ number_format($order->shipping_fee, 0, ',', ' ') }} {{ $order->currency }}
                            @endif
                        </strong>
                    </div>
                    <div class="detail-grand-total">
                        <span>{{ $order->status === 'awaiting_shipping_fee' ? 'Sous-total provisoire' : 'Total' }}</span>
                        <strong>{{ number_format($order->grand_total, 0, ',', ' ') }} {{ $order->currency }}</strong>
                    </div>
                    <div><span>Montant payé</span><strong>{{ number_format($order->amount_paid, 0, ',', ' ') }} {{ $order->currency }}</strong></div>
                </div>
            </section>

            <section class="detail-card">
                <h2>Suivi de la commande</h2>

                <div class="tracking-current tracking-current--{{ $order->status }}">
                    <span>Statut actuel</span>
                    <strong>{{ $statusLabels[$order->status] ?? $order->status }}</strong>
                    @if($order->status === 'cancelled')
                        <p>Cette commande a été annulée. Aucune livraison ne sera effectuée.</p>
                    @elseif($order->status === 'delivered')
                        <p>Votre commande a été livrée. Merci pour votre confiance !</p>
                    @elseif($order->status === 'shipped')
                        <p>Votre commande est en route vers votre adresse de livraison.</p>
                    @elseif($order->status === 'processing')
                        <p>Votre commande est en cours de préparation.</p>
                    @elseif($order->status === 'confirmed')
                        <p>Votre commande a été confirmée par notre équipe.</p>
                    @elseif($order->status === 'awaiting_shipping_fee')
                        <p>Votre commande est enregistrée. Notre équipe prépare le devis des frais de livraison pour votre destination. Aucun paiement ni réservation de stock n'est effectué à cette étape.</p>
                    @elseif($order->status === 'awaiting_customer_confirmation')
                        <p>Votre devis de livraison est prêt. Consultez le message WhatsApp envoyé par notre équipe pour accepter ou refuser la proposition avant son expiration.</p>
                    @else
                        <p>Votre commande est enregistrée et en attente de confirmation.</p>
                    @endif
                </div>

                <div class="order-timeline">
                    @forelse($order->statusHistories as $history)
                        <div class="timeline-item timeline-item--{{ $history->to_status }}">
                            <span class="timeline-dot"></span>
                            <div>
                                <strong>{{ $statusLabels[$history->to_status] ?? $history->to_status }}</strong>
                                <span>{{ $history->created_at?->format('d/m/Y à H:i') }}</span>
                            </div>
                        </div>
                    @empty
                        <p class="detail-muted">Aucune mise à jour de suivi disponible pour le moment.</p>
                    @endforelse
                </div>
            </section>

            <section class="detail-card">
                <h2>Informations de livraison</h2>
                <div class="detail-information">
                    <p><strong>Destinataire :</strong> {{ $order->recipient_name ?: $order->customer_name }}</p>
                    <p><strong>Adresse :</strong> {{ $order->shipping_address_line1 }}</p>
                    @if($order->shipping_address_line2)
                        <p>{{ $order->shipping_address_line2 }}</p>
                    @endif
                    <p><strong>Ville :</strong> {{ $order->shipping_city }}</p>
                    @if($order->shipping_region)
                        <p><strong>Région :</strong> {{ $order->shipping_region }}</p>
                    @endif
                    <p><strong>Pays :</strong> {{ $order->shipping_country }}</p>
                </div>

                @forelse($order->deliveries as $delivery)
                    <div class="delivery-tracking">
                        <strong>Expédition {{ $delivery->delivery_number }}</strong>
                        <p>Statut : {{ $deliveryLabels[$delivery->status] ?? $delivery->status }}</p>
                        @if($delivery->carrier)
                            <p>Transporteur : {{ $delivery->carrier }}</p>
                        @endif
                        @if($delivery->tracking_number)
                            <p>Numéro de suivi :</p>
                            <strong class="tracking-number">{{ $delivery->tracking_number }}</strong>
                        @endif
                        @if($delivery->shipped_at)
                            <p>Expédiée le : {{ $delivery->shipped_at->format('d/m/Y à H:i') }}</p>
                        @endif
                        @if($delivery->delivered_at)
                            <p>Livrée le : {{ $delivery->delivered_at->format('d/m/Y à H:i') }}</p>
                        @endif
                    </div>
                @empty
                    <p class="detail-muted">Les informations d'expédition seront affichées dès leur disponibilité.</p>
                @endforelse
            </section>
        </div>

        <aside class="detail-sidebar">
            <section class="detail-card">
                <h2>Paiement</h2>
                @forelse($order->payments as $payment)
                    <div class="payment-entry">
                        <strong>{{ $payment->payment_method === 'cash_on_delivery' ? 'Paiement à la livraison' : $payment->payment_method }}</strong>
                        <span>{{ $paymentLabels[$payment->status] ?? $payment->status }}</span>
                        <strong>{{ number_format($payment->amount, 0, ',', ' ') }} {{ $payment->currency }}</strong>
                        @if($payment->paid_at)
                            <small>Payé le {{ $payment->paid_at->format('d/m/Y à H:i') }}</small>
                        @endif
                    </div>
                @empty
                    <p class="detail-muted">Aucune information de paiement disponible.</p>
                @endforelse
            </section>

            <section class="detail-card">
                <h2>Contact client</h2>
                <p>{{ $order->customer_name }}</p>
                @if($order->customer_email)
                    <p>{{ $order->customer_email }}</p>
                @endif
                <p>{{ $order->customer_phone }}</p>
            </section>
        </aside>
    </div>
</section>

<style>
.order-detail-page { max-width:1100px; padding-top:45px; padding-bottom:75px; }
.detail-back { display:inline-block; color:#2454d6; text-decoration:none; font-weight:600; margin-bottom:25px; }
.detail-heading { display:flex; justify-content:space-between; align-items:center; gap:20px; margin-bottom:28px; }
.detail-heading h1 { margin:9px 0; color:#101d3a; font-size:30px; }
.detail-heading p { color:#64748b; margin:0; }
.document-download { margin:0 0 24px; }
.document-download-button { display:inline-flex; align-items:center; gap:10px; padding:12px 19px; background:#1d318b; color:#fff; border-radius:9px; text-decoration:none; font-weight:700; font-size:14px; transition:background .2s ease; }
.document-download-button:hover { background:#17266d; }
.document-download-button span { font-size:19px; line-height:1; }
.detail-grid { display:grid; grid-template-columns:minmax(0,1.7fr) minmax(260px,0.8fr); gap:20px; align-items:start; }
.detail-main,.detail-sidebar { display:grid; gap:20px; }
.detail-card { background:white; border:1px solid #e5eaf2; border-radius:13px; padding:23px; }
.detail-card h2 { color:#101d3a; font-size:18px; margin:0 0 20px; }
.detail-product { display:flex; justify-content:space-between; align-items:flex-start; gap:15px; padding:15px 0; border-bottom:1px solid #edf0f5; }
.detail-product div { display:grid; gap:5px; }
.detail-product div strong { color:#101d3a; }
.detail-product span,.detail-muted { color:#64748b; font-size:13px; }
.detail-product > strong { white-space:nowrap; color:#101d3a; }
.detail-totals { display:grid; gap:12px; padding-top:18px; }
.detail-totals div { display:flex; justify-content:space-between; gap:15px; color:#64748b; font-size:14px; }
.detail-totals strong { color:#334155; text-align:right; }
.detail-totals .detail-grand-total { border-top:1px solid #e5eaf2; padding-top:14px; color:#101d3a; font-size:17px; font-weight:700; }
.detail-grand-total strong { color:#1746c7; }
.order-timeline { display:grid; gap:0; }
.tracking-current {
    display:grid;
    gap:7px;
    padding:16px 18px;
    margin-bottom:23px;
    border-radius:10px;
    background:#eff6ff;
    border-left:4px solid #2454d6;
}
.tracking-current > span {
    color:#64748b;
    font-size:12px;
    font-weight:600;
    text-transform:uppercase;
    letter-spacing:.04em;
}
.tracking-current > strong {
    color:#1d318b;
    font-size:16px;
}
.tracking-current p {
    margin:0;
    color:#475569;
    font-size:13px;
    line-height:1.5;
}
.tracking-current--delivered {
    background:#eaf8f0;
    border-left-color:#15945a;
}
.tracking-current--delivered > strong { color:#137447; }
.tracking-current--awaiting_shipping_fee,
.tracking-current--awaiting_customer_confirmation {
    background:#fff7ed;
    border-left-color:#d97706;
}
.tracking-current--awaiting_shipping_fee > strong,
.tracking-current--awaiting_customer_confirmation > strong { color:#92400e; }
.tracking-current--cancelled {
    background:#fff0f0;
    border-left-color:#dc2626;
}
.tracking-current--cancelled > strong { color:#b42318; }
.timeline-item--cancelled .timeline-dot { background:#dc2626; }
.timeline-item--delivered .timeline-dot { background:#15945a; }
.timeline-item--shipped .timeline-dot { background:#7041a6; }
.delivery-tracking .tracking-number {
    display:block;
    margin-top:7px;
    padding:12px;
    border:1px dashed #b8c8e8;
    border-radius:8px;
    background:#fff;
    color:#1d318b;
    font-size:16px;
    font-weight:800;
    letter-spacing:.04em;
    overflow-wrap:anywhere;
}
.timeline-item { display:flex; gap:13px; position:relative; padding-bottom:22px; }
.timeline-item:not(:last-child):before { content:""; position:absolute; width:2px; background:#dbe5f5; top:13px; bottom:0; left:5px; }
.timeline-dot { width:12px; height:12px; flex:0 0 12px; border-radius:50%; background:#2454d6; margin-top:3px; z-index:1; }
.timeline-item div { display:grid; gap:5px; }
.timeline-item strong { color:#101d3a; font-size:14px; }
.timeline-item span:not(.timeline-dot) { color:#64748b; font-size:12px; }
.detail-information p,.delivery-tracking p,.detail-sidebar p { color:#475569; font-size:14px; margin:8px 0; overflow-wrap:anywhere; }
.detail-information strong { color:#334155; }
.delivery-tracking { margin-top:18px; padding:16px; background:#f8fafc; border-radius:9px; }
.delivery-tracking > strong { color:#101d3a; }
.payment-entry { display:grid; gap:9px; padding:13px 0; border-bottom:1px solid #edf0f5; color:#334155; font-size:14px; }
.payment-entry:first-of-type { padding-top:0; }
.payment-entry span,.payment-entry small { color:#64748b; }
.status-pending,.status-awaiting_shipping_fee { background:#fff7df; color:#946200; }
.status-awaiting_customer_confirmation { background:#fce7f3; color:#9d174d; }
.status-confirmed,.status-processing { background:#eaf2ff; color:#2454a6; }
.status-shipped { background:#f1eaff; color:#7041a6; }
.status-delivered { background:#e6f7ee; color:#137447; }
.status-cancelled { background:#feecec; color:#b42318; }
.order-status { border-radius:30px; padding:8px 13px; font-size:12px; font-weight:700; white-space:nowrap; }
@media(max-width:800px) {
    .detail-grid { grid-template-columns:1fr; }
}
@media(max-width:550px) {
    .detail-heading { align-items:flex-start; flex-direction:column; }
    .detail-product { flex-direction:column; }
    .detail-heading h1 { font-size:24px; }
}
</style>
@endsection
