<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>{{ $isPaid ? 'Facture' : 'Bon de commande' }} {{ $order->order_number }}</title>

    <style>
        @page {
            margin: 32px 38px 45px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            color: #243047;
            font-size: 10px;
            line-height: 1.55;
        }

        table {
            border-collapse: collapse;
        }

        .header {
            width: 100%;
            border-bottom: 3px solid #1d318b;
            padding-bottom: 17px;
            margin-bottom: 23px;
        }

        .brand {
            color: #1d318b;
            font-size: 23px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .brand-subtitle {
            color: #718096;
            font-size: 9px;
            letter-spacing: 2px;
            margin-top: 3px;
        }

        .document-label {
            color: #64748b;
            font-size: 9px;
            text-align: right;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .document-title {
            color: #172554;
            font-size: 20px;
            font-weight: bold;
            margin-top: 8px;
        }

        .reference {
            color: #475569;
            font-size: 10px;
            margin-top: 4px;
        }

        .section-title {
            color: #1d318b;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: .5px;
            margin: 0 0 10px;
        }

        .info-table {
            width: 100%;
            margin-bottom: 22px;
        }

        .info-table td {
            width: 50%;
            vertical-align: top;
            padding-right: 8px;
        }

        .info-card {
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            padding: 13px 14px;
            min-height: 105px;
        }

        .info-label {
            color: #64748b;
            font-size: 8px;
            text-transform: uppercase;
            letter-spacing: .7px;
            margin-bottom: 7px;
        }

        .info-name {
            color: #172554;
            font-size: 11px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .info-line {
            color: #475569;
            margin-top: 3px;
        }

        .status-value {
            color: #1d318b;
            font-weight: bold;
        }

        .items {
            width: 100%;
            margin-bottom: 17px;
        }

        .items thead th {
            background: #1d318b;
            color: #fff;
            padding: 10px 8px;
            font-size: 9px;
            text-align: left;
        }

        .items thead th.right,
        .items tbody td.right {
            text-align: right;
        }

        .items tbody td {
            padding: 11px 8px;
            border-bottom: 1px solid #e5eaf1;
            vertical-align: middle;
        }

        .items tbody tr:nth-child(even) {
            background: #f8fafc;
        }

        .product-name {
            color: #172554;
            font-weight: bold;
        }

        .product-reference {
            color: #8491a5;
            font-size: 8px;
            margin-top: 3px;
        }

        .numeric {
            white-space: nowrap;
        }

        .pdf-promotion-label {
            display: inline-block;
            margin-top: 5px;
            padding: 3px 5px;
            background: #fff1f2;
            color: #be123c;
            font-size: 7px;
            font-weight: bold;
        }

        .pdf-promotion-saving {
            margin-top: 4px;
            color: #15803d;
            font-size: 8px;
            font-weight: bold;
        }

        .pdf-old-price {
            color: #94a3b8;
            font-size: 8px;
            text-decoration: line-through;
        }

        .pdf-new-price {
            color: #be123c;
            font-weight: bold;
        }

        .totals-layout {
            width: 100%;
            margin-top: 12px;
        }

        .totals-layout td {
            vertical-align: top;
        }

        .payment-note {
            padding: 12px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            color: #64748b;
            font-size: 9px;
        }

        .totals {
            width: 100%;
            table-layout: fixed;
        }

        .totals td {
            padding: 5px 7px;
        }

        .total-label {
            color: #64748b;
        }

        .total-value {
            text-align: right;
            color: #334155;
            white-space: nowrap;
        }

        .grand-total td {
            background: #1d318b;
            color: #fff;
            font-size: 12px;
            font-weight: bold;
            padding: 11px 8px;
        }

        .grand-total .total-value {
            color: #fff;
        }

        .balance {
            border-top: 1px solid #e2e8f0;
            font-weight: bold;
        }

        .notice {
            margin-top: 18px;
            padding: 12px 14px;
            background: #f8fafc;
            border-left: 3px solid #1d318b;
            color: #475569;
            font-size: 9px;
        }

        .notice strong {
            color: #1d318b;
        }

        .footer {
            position: fixed;
            bottom: -27px;
            left: 0;
            right: 0;
            border-top: 1px solid #e2e8f0;
            padding-top: 8px;
            color: #94a3b8;
            font-size: 8px;
            text-align: center;
        }
    </style>
</head>

<body>

@php
    $currency = $order->currency ?: 'GNF';

    $money = function ($value) use ($currency) {
        return number_format((float) ($value ?? 0), 0, ',', ' ') . ' ' . $currency;
    };

    $delivery = $order->deliveries->first();

    $orderStatuses = [
        'pending' => 'En attente',
        'confirmed' => 'Confirmée',
        'processing' => 'En préparation',
        'shipped' => 'Expédiée',
        'delivered' => 'Livrée',
        'cancelled' => 'Annulée',
    ];

    $paymentStatuses = [
        'pending' => 'En attente',
        'partially_paid' => 'Partiellement payé',
        'paid' => 'Payé',
        'failed' => 'Échoué',
        'refunded' => 'Remboursé',
        'partially_refunded' => 'Partiellement remboursé',
    ];

    $remaining = max(
        0,
        (float) $order->grand_total - (float) $order->amount_paid
    );
@endphp

<table class="header">
    <tr>
        <td>
            <div class="brand">HAIDARAELECTRO</div>
            <div class="brand-subtitle">COMMERCE & TECHNOLOGIE</div>
        </td>
        <td style="text-align:right; vertical-align:bottom;">
            <div class="document-label">Document commercial</div>
            <div class="document-title">
                {{ $isPaid ? 'FACTURE' : 'BON DE COMMANDE' }}
            </div>
            <div class="reference">
                Référence : {{ $order->order_number }}
            </div>
        </td>
    </tr>
</table>

<table class="info-table">
    <tr>
        <td>
            <div class="info-card">
                <div class="info-label">Informations de commande</div>

                <div class="info-name">{{ $order->order_number }}</div>

                <div class="info-line">
                    Date :
                    {{ $order->placed_at?->format('d/m/Y à H:i') ?? $order->created_at?->format('d/m/Y à H:i') }}
                </div>

                <div class="info-line">
                    Statut :
                    <span class="status-value">
                        {{ $orderStatuses[$order->status] ?? $order->status }}
                    </span>
                </div>

                <div class="info-line">
                    Paiement :
                    <span class="status-value">
                        {{ $paymentStatuses[$order->payment_status] ?? $order->payment_status }}
                    </span>
                </div>
            </div>
        </td>

        <td>
            <div class="info-card">
                <div class="info-label">Informations du client</div>

                <div class="info-name">
                    {{ $order->customer_name ?: 'Client' }}
                </div>

                <div class="info-line">
                    Téléphone : {{ $order->customer_phone ?: 'Non renseigné' }}
                </div>

                <div class="info-line">
                    E-mail : {{ $order->customer_email ?: 'Non renseigné' }}
                </div>
            </div>
        </td>
    </tr>
</table>

<h2 class="section-title">Adresse de livraison</h2>

<div class="info-card" style="min-height:0; margin-bottom:22px;">
    <div class="info-name">
        {{ $order->recipient_name ?: $order->customer_name }}
    </div>

    @if($order->shipping_address_line1)
        <div class="info-line">{{ $order->shipping_address_line1 }}</div>
    @endif

    @if($order->shipping_address_line2)
        <div class="info-line">{{ $order->shipping_address_line2 }}</div>
    @endif

    <div class="info-line">
        {{ $order->shipping_city }}
        @if($order->shipping_region)
            , {{ $order->shipping_region }}
        @endif
        @if($order->shipping_postal_code)
            {{ $order->shipping_postal_code }}
        @endif
    </div>

    @if($order->shipping_country)
        <div class="info-line">{{ $order->shipping_country }}</div>
    @endif

    @if($delivery?->recipient_phone)
        <div class="info-line">
            Téléphone de livraison : {{ $delivery->recipient_phone }}
        </div>
    @endif
</div>

<h2 class="section-title">Détail des articles commandés</h2>

<table class="items">
    <thead>
        <tr>
            <th style="width:43%;">Désignation</th>
            <th class="right" style="width:21%;">Prix unitaire</th>
            <th class="right" style="width:12%;">Qté</th>
            <th class="right" style="width:24%;">Montant</th>
        </tr>
    </thead>

    <tbody>
        @forelse($order->items as $item)
            <tr>
                @php
                    $promotionSnapshot = $item->product_options['promotion'] ?? null;
                @endphp

                <td>
                    <div class="product-name">{{ $item->product_name }}</div>

                    @if($item->product_sku)
                        <div class="product-reference">
                            Référence : {{ $item->product_sku }}
                        </div>
                    @endif

                    @if($promotionSnapshot && $item->discount_amount > 0)
                        <div class="pdf-promotion-label">PROMOTION APPLIQUÉE</div>
                        <div class="pdf-promotion-saving">
                            Économie : {{ $money($item->discount_amount) }}
                        </div>
                    @endif
                </td>

                <td class="right numeric">
                    @if($promotionSnapshot && $item->discount_amount > 0)
                        <div class="pdf-old-price">{{ $money($item->unit_price) }}</div>
                        <div class="pdf-new-price">
                            {{ $money($promotionSnapshot['unit_price_after_discount'] ?? ($item->unit_price - (int) floor($item->discount_amount / max(1, $item->quantity)))) }}
                        </div>
                    @else
                        {{ $money($item->unit_price) }}
                    @endif
                </td>

                <td class="right numeric">{{ $item->quantity }}</td>

                <td class="right numeric">
                    <strong>{{ $money($item->line_total) }}</strong>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="4">Aucun article enregistré.</td>
            </tr>
        @endforelse
    </tbody>
</table>

<table class="totals-layout">
    <tr>
        <td style="width:48%; padding-right:12px;">
            <div class="payment-note">
                <strong>Informations de paiement</strong><br><br>

                Mode de règlement : Paiement à la livraison<br>
                Devise : {{ $currency }}<br>

                @if($order->amount_refunded > 0)
                    Montant remboursé :
                    {{ $money($order->amount_refunded) }}
                @endif
            </div>
        </td>

        <td style="width:52%;">
            <table class="totals">
                <tr>
                    <td class="total-label">Sous-total</td>
                    <td class="total-value">{{ $money($order->items_subtotal) }}</td>
                </tr>

                <tr>
                    <td class="total-label">Remise</td>
                    <td class="total-value">- {{ $money($order->discount_total) }}</td>
                </tr>

                <tr>
                    <td class="total-label">Frais de livraison</td>
                    <td class="total-value">{{ $money($order->shipping_fee) }}</td>
                </tr>

                <tr class="grand-total">
                    <td>Total à payer</td>
                    <td class="total-value">{{ $money($order->grand_total) }}</td>
                </tr>

                <tr>
                    <td class="total-label">Montant payé</td>
                    <td class="total-value">{{ $money($order->amount_paid) }}</td>
                </tr>

                <tr class="balance">
                    <td>Reste à payer</td>
                    <td class="total-value">{{ $money($remaining) }}</td>
                </tr>
            </table>
        </td>
    </tr>
</table>

@if(!$isPaid)
    <div class="notice">
        <strong>Important :</strong>
        ce bon de commande récapitule votre commande.
        Il ne constitue pas un justificatif de paiement.
        La facture définitive sera disponible après confirmation du paiement intégral.
    </div>
@else
    <div class="notice">
        <strong>Paiement :</strong>
        le paiement intégral de cette commande est enregistré dans notre système.
    </div>
@endif

@if($order->customer_note)
    <div class="notice">
        <strong>Votre note :</strong><br>
        {{ $order->customer_note }}
    </div>
@endif

<div class="footer">
    HAIDARAELECTRO — Merci pour votre confiance.
    Document généré le {{ now()->format('d/m/Y à H:i') }}.
</div>

</body>
</html>
