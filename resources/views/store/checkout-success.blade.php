@extends('layouts.store')

@section('title', 'Suivi de votre commande')

@section('content')
<style>
    .success-page{max-width:850px;margin:55px auto;padding:0 20px 60px;color:#172033}
    .success-card{background:#fff;border:1px solid #e5eaf1;border-radius:18px;padding:35px;box-shadow:0 10px 35px rgba(15,23,42,.06)}
    .success-icon{width:64px;height:64px;border-radius:50%;display:grid;place-items:center;background:#dcfce7;color:#15803d;font-size:32px;margin-bottom:20px}
    .success-card h1{font-size:28px;margin:0 0 10px}
    .success-intro{color:#64748b;line-height:1.6}
    .success-number{background:#f8fafc;border:1px dashed #cbd5e1;border-radius:12px;padding:16px;margin:24px 0}
    .success-number span{display:block;color:#64748b;font-size:13px;margin-bottom:5px}
    .success-number strong{font-size:20px;letter-spacing:.5px}
    .success-section{border-top:1px solid #e5eaf1;padding-top:20px;margin-top:22px}
    .success-section h2{font-size:17px;margin:0 0 14px}
    .success-line{display:flex;justify-content:space-between;gap:16px;padding:9px 0;font-size:14px}
    .success-muted{color:#64748b}
    .success-total{font-size:18px;font-weight:800;border-top:1px solid #e5eaf1;margin-top:10px;padding-top:16px}
    .success-actions{display:flex;gap:12px;flex-wrap:wrap;margin-top:28px}
    .success-button{display:inline-block;padding:13px 18px;border-radius:10px;text-decoration:none;font-weight:700;background:#1d4ed8;color:white}
    .success-button.secondary{background:#eff6ff;color:#1d4ed8}
    @media(max-width:520px){.success-card{padding:23px}.success-card h1{font-size:24px}.success-line{font-size:13px}}
</style>

<div class="success-page">
    <div class="success-card">
        <div class="success-icon">✓</div>

        @if ($order->status === 'awaiting_shipping_fee')
            <h1>Votre demande a bien été enregistrée !</h1>
            <p class="success-intro">
                Merci pour votre confiance. Notre équipe va calculer les frais de livraison
                selon votre destination. Vous recevrez une proposition à accepter avant
                la confirmation définitive de votre commande.
                Aucun stock n'est réservé et aucun paiement n'est demandé à cette étape.
            </p>
        @else
            <h1>Votre commande a bien été enregistrée !</h1>
            <p class="success-intro">
                Merci pour votre confiance. Votre commande est enregistrée et sera traitée
                par notre équipe. Le paiement sera effectué en espèces à la livraison.
            </p>
        @endif

        <div class="success-number">
            <span>Numéro de commande</span>
            <strong>{{ $order->order_number }}</strong>
        </div>

        <div class="success-section">
            <h2>État de la commande</h2>
            <div class="success-line">
                <span class="success-muted">Statut</span>
                <strong>
                    @if ($order->status === 'awaiting_shipping_fee')
                        En attente du devis de livraison
                    @else
                        En attente de traitement
                    @endif
                </strong>
            </div>
            <div class="success-line">
                <span class="success-muted">Paiement</span>
                <strong>
                    @if ($order->status === 'awaiting_shipping_fee')
                        Non demandé — en attente de votre accord
                    @else
                        À la livraison — non payé
                    @endif
                </strong>
            </div>
        </div>

        <div class="success-section">
            <h2>Articles commandés</h2>
            @foreach ($order->items as $item)
                <div class="success-line">
                    <span>{{ $item->product_name }} × {{ $item->quantity }}</span>
                    <strong>{{ number_format($item->line_total, 0, ',', ' ') }} GNF</strong>
                </div>
            @endforeach

            <div class="success-line">
                <span class="success-muted">Livraison</span>
                <strong>
                    @if ($order->status === 'awaiting_shipping_fee')
                        À déterminer
                    @else
                        Gratuite
                    @endif
                </strong>
            </div>
            <div class="success-line success-total">
                <span>
                    {{ $order->status === 'awaiting_shipping_fee'
                        ? 'Sous-total hors livraison'
                        : 'Total à payer' }}
                </span>
                <span>{{ number_format($order->grand_total, 0, ',', ' ') }} GNF</span>
            </div>
        </div>

        <div class="success-section">
            <h2>Adresse de livraison</h2>
            <p style="line-height:1.7;margin:0">
                <strong>{{ $order->recipient_name }}</strong><br>
                {{ $order->shipping_address_line1 }}<br>
                @if ($order->shipping_address_line2)
                    {{ $order->shipping_address_line2 }}<br>
                @endif
                {{ $order->shipping_city }}
                @if ($order->shipping_region), {{ $order->shipping_region }}@endif<br>
                {{ $order->shipping_country }}<br>
                Téléphone : {{ $order->customer_phone }}
            </p>
        </div>

        <div class="success-actions">
            <a class="success-button" href="{{ route('home') }}">Retour à la boutique</a>
            @auth
                <a class="success-button secondary" href="{{ route('store.account') }}">Mon compte</a>
            @endauth
        </div>
    </div>
</div>
@endsection
