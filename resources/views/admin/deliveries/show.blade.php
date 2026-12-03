<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Livraison {{ $delivery->delivery_number }} | HAIDARAELECTRO</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: #F1F5F9;
            color: #1E293B;
            font-family: Arial, sans-serif;
        }

        main {
            max-width: 1450px;
            margin: 35px auto;
            padding: 0 24px 40px;
        }

        h1, h2, h3 { color: #101D3A; }

        h1 { margin: 0 0 8px; font-size: 27px; }
        h2 { margin: 0 0 20px; font-size: 18px; }

        .subtitle { color: #64748B; font-size: 13px; }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .button {
            display: inline-block;
            padding: 11px 16px;
            border-radius: 8px;
            background: #2563EB;
            color: white;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
        }

        .button-secondary {
            background: #E2E8F0;
            color: #334155;
        }

        .layout {
            display: grid;
            grid-template-columns: minmax(0, 1.6fr) minmax(280px, 1fr);
            gap: 20px;
            align-items: start;
        }

        .column {
            display: grid;
            gap: 20px;
            min-width: 0;
        }

        .card {
            padding: 22px;
            border: 1px solid #E2E8F0;
            border-radius: 13px;
            background: white;
            min-width: 0;
        }

        .status {
            display: inline-block;
            padding: 7px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .pending { background: #FEF3C7; color: #92400E; }
        .preparing, .picked_up { background: #DBEAFE; color: #1E40AF; }
        .in_transit { background: #E0E7FF; color: #4338CA; }
        .delivered { background: #DCFCE7; color: #166534; }
        .failed, .cancelled { background: #FEE2E2; color: #991B1B; }
        .returned { background: #F3E8FF; color: #6B21A8; }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .info-label {
            margin-bottom: 7px;
            color: #64748B;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .info-value {
            color: #101D3A;
            font-size: 14px;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .info-block { min-width: 0; }

        .address {
            padding: 16px;
            border-radius: 10px;
            background: #F8FAFC;
            color: #334155;
            font-size: 13px;
            line-height: 1.8;
        }

        .order-link {
            color: #2563EB;
            text-decoration: none;
            font-weight: 700;
        }

        .timeline {
            display: grid;
            gap: 0;
        }

        .timeline-item {
            position: relative;
            padding: 0 0 22px 24px;
            border-left: 2px solid #DBEAFE;
        }

        .timeline-item:last-child {
            padding-bottom: 0;
            border-left-color: transparent;
        }

        .timeline-item::before {
            position: absolute;
            top: 2px;
            left: -6px;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: #2563EB;
            content: "";
        }

        .timeline-title {
            color: #101D3A;
            font-size: 13px;
            font-weight: 700;
        }

        .timeline-date {
            margin-top: 5px;
            color: #64748B;
            font-size: 11px;
        }

        .note {
            padding: 13px;
            border-radius: 9px;
            background: #F8FAFC;
            color: #475569;
            font-size: 13px;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        .divider {
            height: 1px;
            margin: 20px 0;
            background: #E2E8F0;
        }

        @media (max-width: 850px) {
            .layout { grid-template-columns: 1fr; }
        }

        @media (max-width: 600px) {
            main { margin: 22px auto; padding: 0 13px 30px; }
            .topbar { align-items: flex-start; flex-direction: column; }
            h1 { font-size: 22px; }
            .card { padding: 17px; }
            .info-grid { gap: 16px 10px; }
        }
    </style>
</head>
<body>

@include('admin.partials.navigation')

@php
    $statusLabels = [
        'pending' => 'En attente',
        'preparing' => 'En préparation',
        'picked_up' => 'Prise en charge',
        'in_transit' => 'En transit',
        'delivered' => 'Livrée',
        'failed' => 'Échec de livraison',
        'returned' => 'Retournée',
        'cancelled' => 'Annulée',
    ];

    $orderStatusLabels = [
        'pending' => 'En attente',
        'confirmed' => 'Confirmée',
        'processing' => 'En préparation',
        'shipped' => 'Expédiée',
        'delivered' => 'Livrée',
        'cancelled' => 'Annulée',
    ];
@endphp

<main>
    <div class="topbar">
        <div>
            <h1>Détail de la livraison</h1>
            <p class="subtitle">{{ $delivery->delivery_number }}</p>
        </div>

        <a href="{{ route('admin.deliveries.index') }}" class="button button-secondary">
            ← Retour aux livraisons
        </a>
    </div>

    <div class="layout">
        <div class="column">

            <section class="card">
                <h2>Informations générales</h2>

                <div style="margin-bottom:20px">
                    <span class="status {{ $delivery->status }}">
                        {{ $statusLabels[$delivery->status] ?? $delivery->status }}
                    </span>
                </div>

                <div class="info-grid">
                    <div class="info-block">
                        <div class="info-label">Numéro de livraison</div>
                        <div class="info-value">{{ $delivery->delivery_number }}</div>
                    </div>

                    <div class="info-block">
                        <div class="info-label">Numéro de commande</div>
                        <div class="info-value">
                            {{ $delivery->order?->order_number ?? '—' }}
                        </div>
                    </div>

                    <div class="info-block">
                        <div class="info-label">Mode de livraison</div>
                        <div class="info-value">
                            {{ ucfirst(str_replace('_', ' ', $delivery->delivery_method ?? 'Non renseigné')) }}
                        </div>
                    </div>

                    <div class="info-block">
                        <div class="info-label">Frais de livraison</div>
                        <div class="info-value">
                            {{ number_format($delivery->delivery_fee, 0, ',', ' ') }} GNF
                        </div>
                    </div>

                    <div class="info-block">
                        <div class="info-label">Date de création</div>
                        <div class="info-value">{{ $delivery->created_at?->format('d/m/Y H:i') }}</div>
                    </div>

                    <div class="info-block">
                        <div class="info-label">Dernière mise à jour</div>
                        <div class="info-value">{{ $delivery->updated_at?->format('d/m/Y H:i') }}</div>
                    </div>
                </div>
            </section>

            <section class="card">
                <h2>Destinataire et adresse</h2>

                <div class="info-grid" style="margin-bottom:22px">
                    <div class="info-block">
                        <div class="info-label">Nom du destinataire</div>
                        <div class="info-value">{{ $delivery->recipient_name }}</div>
                    </div>

                    <div class="info-block">
                        <div class="info-label">Téléphone</div>
                        <div class="info-value">{{ $delivery->recipient_phone }}</div>
                    </div>
                </div>

                <div class="info-label">Adresse de livraison</div>
                <div class="address">
                    {{ $delivery->address_line1 }}<br>

                    @if($delivery->address_line2)
                        {{ $delivery->address_line2 }}<br>
                    @endif

                    {{ $delivery->city }}

                    @if($delivery->region)
                        , {{ $delivery->region }}
                    @endif

                    @if($delivery->postal_code)
                        {{ $delivery->postal_code }}
                    @endif

                    <br>{{ $delivery->country }}
                </div>
            </section>

            <section class="card">
                <h2>Transport et suivi</h2>

                <div class="info-grid">
                    <div class="info-block">
                        <div class="info-label">Transporteur / livreur</div>
                        <div class="info-value">{{ $delivery->carrier ?: 'Non renseigné' }}</div>
                    </div>

                    <div class="info-block">
                        <div class="info-label">Numéro de suivi</div>
                        <div class="info-value">{{ $delivery->tracking_number ?: 'Non renseigné' }}</div>
                    </div>

                    <div class="info-block">
                        <div class="info-label">Date d'expédition</div>
                        <div class="info-value">
                            {{ $delivery->shipped_at?->format('d/m/Y H:i') ?? 'Non expédiée' }}
                        </div>
                    </div>

                    <div class="info-block">
                        <div class="info-label">Date de livraison</div>
                        <div class="info-value">
                            {{ $delivery->delivered_at?->format('d/m/Y H:i') ?? 'Non livrée' }}
                        </div>
                    </div>
                </div>

                @if($delivery->failure_reason)
                    <div class="divider"></div>
                    <div class="info-label">Motif de l'échec</div>
                    <div class="note">{{ $delivery->failure_reason }}</div>
                @endif

                @if($delivery->notes)
                    <div class="divider"></div>
                    <div class="info-label">Notes</div>
                    <div class="note">{{ $delivery->notes }}</div>
                @endif
            </section>
        </div>

        <div class="column">

            <section class="card">
                <h2>Commande associée</h2>

                @if($delivery->order)
                    <div class="info-label">Référence</div>
                    <div class="info-value">
                        {{ $delivery->order->order_number }}
                    </div>

                    <div class="divider"></div>

                    <div class="info-label">Client</div>
                    <div class="info-value">
                        {{ $delivery->order->customer_name }}
                    </div>

                    <div class="divider"></div>

                    <div class="info-label">Téléphone</div>
                    <div class="info-value">
                        {{ $delivery->order->customer_phone }}
                    </div>

                    <div class="divider"></div>

                    <div class="info-label">Montant de la commande</div>
                    <div class="info-value">
                        {{ number_format($delivery->order->grand_total, 0, ',', ' ') }}
                        {{ $delivery->order->currency }}
                    </div>

                    <div class="divider"></div>

                    <div class="info-label">Statut de la commande</div>
                    <div class="info-value">
                        {{ $orderStatusLabels[$delivery->order->status] ?? $delivery->order->status }}
                    </div>

                    <div style="margin-top:20px">
                        <a class="button"
                           href="{{ route('admin.orders.show', $delivery->order->id) }}">
                            Consulter la commande →
                        </a>
                    </div>
                @else
                    <p class="subtitle">Aucune commande associée.</p>
                @endif
            </section>

            <section class="card">
                <h2>Historique de la commande</h2>

                @if($delivery->order && $delivery->order->statusHistories->count())
                    <div class="timeline">
                        @foreach($delivery->order->statusHistories->sortByDesc('created_at') as $history)
                            <div class="timeline-item">
                                <div class="timeline-title">
                                    {{ $orderStatusLabels[$history->to_status] ?? $history->to_status }}
                                </div>

                                <div class="timeline-date">
                                    {{ $history->created_at?->format('d/m/Y à H:i') }}
                                </div>

                                @if($history->notes)
                                    <div class="note" style="margin-top:9px">
                                        {{ $history->notes }}
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="subtitle">Aucun historique disponible.</p>
                @endif
            </section>
        </div>
    </div>
</main>

</body>
</html>
