@extends('layouts.store')

@section('title', 'Proposition de livraison — HAIDARAELECTRO')

@section('content')
<style>
    .quote-page{max-width:850px;margin:55px auto;padding:0 20px 65px;color:#172033}
    .quote-card{background:#fff;border:1px solid #e5eaf1;border-radius:18px;padding:35px;box-shadow:0 10px 35px rgba(15,23,42,.06)}
    .quote-icon{width:64px;height:64px;border-radius:50%;display:grid;place-items:center;background:#eff6ff;color:#1d4ed8;font-size:30px;margin-bottom:20px}
    .quote-card h1{font-size:27px;margin:0 0 10px;font-weight:800}
    .quote-intro{color:#64748b;line-height:1.7;margin:0}
    .quote-number{background:#f8fafc;border:1px dashed #cbd5e1;border-radius:12px;padding:16px;margin:24px 0}
    .quote-number span{display:block;color:#64748b;font-size:13px;margin-bottom:5px}
    .quote-number strong{font-size:19px;letter-spacing:.4px}
    .quote-section{border-top:1px solid #e5eaf1;padding-top:20px;margin-top:22px}
    .quote-section h2{font-size:17px;margin:0 0 14px}
    .quote-line{display:flex;justify-content:space-between;gap:16px;padding:10px 0;font-size:14px}
    .quote-muted{color:#64748b}
    .quote-total{font-size:19px;font-weight:800;border-top:1px solid #e5eaf1;margin-top:10px;padding-top:17px}
    .quote-address{line-height:1.8;margin:0;font-size:14px}
    .quote-payment{padding:15px;background:#eff6ff;border:1px solid #bfdbfe;border-radius:11px;color:#1e40af;font-size:13px;line-height:1.6;margin-top:20px}
    .quote-actions{display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-top:28px}
    .quote-button{display:block;width:100%;padding:14px 16px;border:0;border-radius:10px;text-align:center;text-decoration:none;font-size:14px;font-weight:750;cursor:pointer}
    .quote-accept{background:#1d4ed8;color:white}
    .quote-accept:hover{background:#1e40af}
    .quote-decline{background:#fff;color:#b91c1c;border:1px solid #fecaca}
    .quote-decline:hover{background:#fef2f2}
    .quote-alert{padding:14px 16px;border-radius:10px;background:#fef2f2;color:#991b1b;margin:20px 0;line-height:1.6;font-size:14px}
    .quote-result{padding:16px;border-radius:11px;margin-top:22px;line-height:1.6;font-size:14px}
    .quote-result.success{background:#f0fdf4;border:1px solid #bbf7d0;color:#166534}
    .quote-result.cancelled{background:#fff7ed;border:1px solid #fed7aa;color:#9a3412}
    .quote-back{display:inline-block;margin-top:22px;color:#1d4ed8;text-decoration:none;font-weight:700}
    @media(max-width:560px){.quote-card{padding:23px}.quote-card h1{font-size:23px}.quote-actions{grid-template-columns:1fr}.quote-line{font-size:13px}}
</style>

<div class="quote-page">
    <div class="quote-card">
        <div class="quote-icon">
            @if($decisionSubmitted && $order->status === 'confirmed')
                ✓
            @elseif($decisionSubmitted && $order->status === 'cancelled')
                !
            @else
                GNF
            @endif
        </div>

        @if($decisionSubmitted && $order->status === 'confirmed')
            <h1>Votre commande est confirmée !</h1>
            <p class="quote-intro">
                Merci d'avoir accepté notre proposition de livraison.
                Votre commande est maintenant confirmée et le stock a été réservé.
            </p>
        @elseif($decisionSubmitted && $order->status === 'cancelled')
            <h1>Proposition refusée</h1>
            <p class="quote-intro">
                Votre refus a bien été enregistré. Cette commande est annulée.
                Aucun paiement n'a été créé et aucun stock n'a été réservé.
            </p>
        @else
            <h1>Votre proposition de livraison</h1>
            <p class="quote-intro">
                Consultez les frais de livraison calculés pour votre destination.
                Vous pouvez accepter ou refuser cette proposition avant la confirmation
                définitive de votre commande.
            </p>
        @endif

        <div class="quote-number">
            <span>Numéro de commande</span>
            <strong>{{ $order->order_number }}</strong>
        </div>

        @if($errors->any())
            <div class="quote-alert">
                <strong>Votre décision n'a pas pu être enregistrée :</strong>
                <ul style="margin:7px 0 0;padding-left:20px">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <p style="margin:8px 0 0">
                    Si le stock est devenu insuffisant, contactez notre service client.
                </p>
            </div>
        @endif

        <div class="quote-section">
            <h2>Récapitulatif de votre commande</h2>

            @foreach($order->items as $item)
                <div class="quote-line">
                    <span>
                        {{ $item->product_name }} × {{ $item->quantity }}
                    </span>
                    <strong>{{ number_format($item->line_total, 0, ',', ' ') }} GNF</strong>
                </div>
            @endforeach

            <div class="quote-line">
                <span class="quote-muted">Sous-total des articles</span>
                <strong>{{ number_format($order->items_subtotal - $order->discount_total, 0, ',', ' ') }} GNF</strong>
            </div>

            <div class="quote-line">
                <span class="quote-muted">Frais de livraison</span>
                <strong>{{ number_format($order->shipping_fee, 0, ',', ' ') }} GNF</strong>
            </div>

            <div class="quote-line quote-total">
                <span>Total à payer à la livraison</span>
                <span>{{ number_format($order->grand_total, 0, ',', ' ') }} GNF</span>
            </div>
        </div>

        <div class="quote-section">
            <h2>Adresse de livraison</h2>
            <p class="quote-address">
                <strong>{{ $order->recipient_name }}</strong><br>
                {{ $order->shipping_address_line1 }}<br>
                @if($order->shipping_address_line2)
                    {{ $order->shipping_address_line2 }}<br>
                @endif
                {{ $order->shipping_city }}
                @if($order->shipping_region), {{ $order->shipping_region }}@endif<br>
                {{ $order->shipping_country }}<br>
                Téléphone : {{ $order->customer_phone }}
            </p>
        </div>

        <div class="quote-payment">
            <strong>Paiement à la livraison</strong><br>
            Aucun paiement en ligne n'est demandé. Si vous acceptez,
            le montant total sera réglé en espèces lors de la réception de votre commande.
        </div>

        @if(!$decisionSubmitted && $order->status === 'awaiting_customer_confirmation')
            <div class="quote-actions">
                <form method="POST" action="{{ request()->fullUrl() }}">
                    @csrf
                    <input type="hidden" name="decision" value="accepted">
                    <button type="submit" class="quote-button quote-accept">
                        Accepter la proposition
                    </button>
                </form>

                <form method="POST" action="{{ request()->fullUrl() }}"
                      onsubmit="return confirm('Voulez-vous vraiment refuser cette proposition et annuler la commande ?');">
                    @csrf
                    <input type="hidden" name="decision" value="declined">
                    <button type="submit" class="quote-button quote-decline">
                        Refuser la proposition
                    </button>
                </form>
            </div>
        @elseif($decisionSubmitted && $order->status === 'confirmed')
            <div class="quote-result success">
                <strong>Commande confirmée.</strong><br>
                Votre commande est en attente de préparation. Le paiement reste à effectuer à la livraison.
            </div>
        @elseif($decisionSubmitted && $order->status === 'cancelled')
            <div class="quote-result cancelled">
                <strong>Commande annulée.</strong><br>
                Merci de nous avoir informés de votre décision.
            </div>
        @endif

        <a class="quote-back" href="{{ route('home') }}">← Retour à la boutique</a>
    </div>
</div>
@endsection
