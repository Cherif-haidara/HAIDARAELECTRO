<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détail du paiement | HAIDARAELECTRO</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: #F1F5F9;
            color: #1E293B;
            font-family: Arial, sans-serif;
        }

        main {
            max-width: 1250px;
            margin: 35px auto;
            padding: 0 24px;
        }

        .heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        h1 {
            margin: 0 0 8px;
            color: #101D3A;
            font-size: 28px;
        }

        h2 {
            margin: 0 0 20px;
            color: #101D3A;
            font-size: 18px;
        }

        .subtitle {
            margin: 0;
            color: #64748B;
            font-size: 14px;
        }

        .button {
            display: inline-block;
            padding: 11px 16px;
            border-radius: 8px;
            background: #2563EB;
            color: white;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            white-space: nowrap;
        }

        .button-secondary {
            background: #E2E8F0;
            color: #334155;
        }

        .layout {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }

        .panel {
            padding: 24px;
            border: 1px solid #E2E8F0;
            border-radius: 13px;
            background: white;
            margin-bottom: 20px;
        }

        .amount {
            margin: 10px 0;
            color: #101D3A;
            font-size: 32px;
            font-weight: 800;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .pending { background: #FEF3C7; color: #92400E; }
        .processing { background: #DBEAFE; color: #1E40AF; }
        .paid, .succeeded { background: #DCFCE7; color: #166534; }
        .failed, .cancelled { background: #FEE2E2; color: #991B1B; }
        .refunded { background: #F3E8FF; color: #6B21A8; }
        .partially_refunded { background: #FFEDD5; color: #9A3412; }

        .details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .detail-label {
            margin-bottom: 6px;
            color: #94A3B8;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .detail-value {
            color: #1E293B;
            font-size: 14px;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .transactions {
            overflow-x: auto;
            border: 1px solid #E2E8F0;
            border-radius: 13px;
            background: white;
        }

        table {
            width: 100%;
            min-width: 850px;
            border-collapse: collapse;
        }

        th, td {
            padding: 15px;
            border-bottom: 1px solid #E2E8F0;
            text-align: left;
            font-size: 13px;
        }

        th {
            background: #F8FAFC;
            color: #64748B;
            font-size: 11px;
            text-transform: uppercase;
        }

        tbody tr:last-child td { border-bottom: 0; }

        .empty {
            padding: 35px;
            color: #64748B;
            text-align: center;
        }

        .notes {
            padding: 14px;
            border-radius: 9px;
            background: #F8FAFC;
            color: #475569;
            font-size: 13px;
            white-space: pre-wrap;
        }

        @media(max-width: 750px) {
            main { margin-top: 25px; padding: 0 14px; }
            .heading { align-items: flex-start; flex-direction: column; }
            h1 { font-size: 23px; }
            .layout { grid-template-columns: 1fr; gap: 0; }
            .details { grid-template-columns: 1fr; }
            .panel { padding: 18px; }
            .amount { font-size: 26px; }
        }
    </style>
</head>

<body>

@include('admin.partials.navigation')

<main>
    <div class="heading">
        <div>
            <h1>Détail du paiement</h1>
            <p class="subtitle">
                Paiement #{{ $payment->id }}
                @if($payment->order)
                    — Commande {{ $payment->order->order_number }}
                @endif
            </p>
        </div>

        <a href="{{ route('admin.payments.index') }}" class="button button-secondary">
            ← Retour aux paiements
        </a>
    </div>

    <div class="layout">
        <section class="panel">
            <div class="detail-label">Montant du paiement</div>
            <div class="amount">
                {{ number_format($payment->amount, 0, ',', ' ') }}
                {{ $payment->currency }}
            </div>

            <span class="status {{ $payment->status }}">
                @switch($payment->status)
                    @case('pending') En attente @break
                    @case('processing') En traitement @break
                    @case('paid') Payé @break
                    @case('failed') Échoué @break
                    @case('cancelled') Annulé @break
                    @case('refunded') Remboursé @break
                    @case('partially_refunded') Partiellement remboursé @break
                    @default {{ $payment->status }}
                @endswitch
            </span>
        </section>

        <section class="panel">
            <h2>Informations du paiement</h2>

            <div class="details">
                <div>
                    <div class="detail-label">Méthode</div>
                    <div class="detail-value">
                        @if($payment->payment_method === 'cash_on_delivery')
                            Espèces à la livraison
                        @else
                            {{ $payment->payment_method }}
                        @endif
                    </div>
                </div>

                <div>
                    <div class="detail-label">Fournisseur</div>
                    <div class="detail-value">{{ $payment->provider ?: '—' }}</div>
                </div>

                <div>
                    <div class="detail-label">Référence</div>
                    <div class="detail-value">{{ $payment->payment_reference ?: '—' }}</div>
                </div>

                <div>
                    <div class="detail-label">Créé le</div>
                    <div class="detail-value">{{ $payment->created_at?->format('d/m/Y à H:i') ?? '—' }}</div>
                </div>

                <div>
                    <div class="detail-label">Payé le</div>
                    <div class="detail-value">{{ $payment->paid_at?->format('d/m/Y à H:i') ?? 'Non payé' }}</div>
                </div>

                <div>
                    <div class="detail-label">Remboursé le</div>
                    <div class="detail-value">{{ $payment->refunded_at?->format('d/m/Y à H:i') ?? '—' }}</div>
                </div>
            </div>
        </section>
    </div>

    <section class="panel">
        <h2>Informations de la commande</h2>

        @if($payment->order)
            <div class="details">
                <div>
                    <div class="detail-label">Référence commande</div>
                    <div class="detail-value">{{ $payment->order->order_number }}</div>
                </div>

                <div>
                    <div class="detail-label">Client</div>
                    <div class="detail-value">{{ $payment->order->customer_name }}</div>
                </div>

                <div>
                    <div class="detail-label">Téléphone</div>
                    <div class="detail-value">{{ $payment->order->customer_phone ?: '—' }}</div>
                </div>

                <div>
                    <div class="detail-label">Total de la commande</div>
                    <div class="detail-value">
                        {{ number_format($payment->order->grand_total, 0, ',', ' ') }}
                        {{ $payment->order->currency }}
                    </div>
                </div>

                <div>
                    <div class="detail-label">Montant encaissé</div>
                    <div class="detail-value">
                        {{ number_format($payment->order->amount_paid, 0, ',', ' ') }}
                        {{ $payment->order->currency }}
                    </div>
                </div>

                <div>
                    <div class="detail-label">Statut de la commande</div>
                    <div class="detail-value">{{ $payment->order->status }}</div>
                </div>
            </div>
        @else
            <p class="subtitle">La commande associée n'est pas disponible.</p>
        @endif
    </section>

    @if($payment->failure_reason)
        <section class="panel">
            <h2>Motif de l'échec</h2>
            <div class="notes">{{ $payment->failure_reason }}</div>
        </section>
    @endif

    <section class="panel">
        <h2>Historique des transactions</h2>

        <div class="transactions">
            @if($payment->transactions->isNotEmpty())
                <table>
                    <thead>
                        <tr>
                            <th>Type</th>
                            <th>Date</th>
                            <th>Montant</th>
                            <th>Fournisseur</th>
                            <th>Identifiant transaction</th>
                            <th>Statut</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($payment->transactions as $transaction)
                            <tr>
                                <td>
                                    @switch($transaction->type)
                                        @case('authorization') Autorisation @break
                                        @case('capture') Capture @break
                                        @case('charge') Encaissement @break
                                        @case('refund') Remboursement @break
                                        @case('void') Annulation @break
                                        @case('adjustment') Ajustement @break
                                        @default {{ $transaction->type }}
                                    @endswitch
                                </td>

                                <td>{{ $transaction->created_at?->format('d/m/Y H:i') ?? '—' }}</td>

                                <td>
                                    <strong>
                                        {{ number_format($transaction->amount, 0, ',', ' ') }}
                                        {{ $transaction->currency }}
                                    </strong>
                                </td>

                                <td>{{ $transaction->provider ?: '—' }}</td>

                                <td>{{ $transaction->provider_transaction_id ?: '—' }}</td>

                                <td>
                                    <span class="status {{ $transaction->status }}">
                                        @switch($transaction->status)
                                            @case('pending') En attente @break
                                            @case('succeeded') Réussie @break
                                            @case('failed') Échouée @break
                                            @default {{ $transaction->status }}
                                        @endswitch
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="empty">
                    Aucune transaction enregistrée pour ce paiement.
                </div>
            @endif
        </div>
    </section>
</main>

</body>
</html>
