<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des paiements | HAIDARAELECTRO</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: #F1F5F9;
            color: #1E293B;
            font-family: Arial, sans-serif;
        }

        main {
            max-width: 1500px;
            margin: 35px auto;
            padding: 0 24px;
        }

        .heading { margin-bottom: 25px; }

        h1 {
            margin: 0 0 8px;
            color: #101D3A;
            font-size: 28px;
        }

        .subtitle {
            margin: 0;
            color: #64748B;
            font-size: 14px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 22px;
        }

        .stat {
            padding: 21px;
            border: 1px solid #E2E8F0;
            border-radius: 13px;
            background: white;
        }

        .stat-label {
            color: #64748B;
            font-size: 12px;
            font-weight: 700;
        }

        .stat-value {
            margin-top: 10px;
            color: #101D3A;
            font-size: 25px;
            font-weight: 800;
        }

        .stat-detail {
            margin-top: 6px;
            color: #94A3B8;
            font-size: 11px;
        }

        .filters {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr 1fr auto auto;
            gap: 12px;
            padding: 20px;
            margin-bottom: 20px;
            border: 1px solid #E2E8F0;
            border-radius: 13px;
            background: white;
        }

        input, select {
            width: 100%;
            min-width: 0;
            padding: 11px 12px;
            border: 1px solid #CBD5E1;
            border-radius: 8px;
            background: white;
            color: #1E293B;
            font-size: 13px;
        }

        input:focus, select:focus {
            outline: 2px solid #BFDBFE;
            border-color: #2563EB;
        }

        .button {
            display: inline-block;
            padding: 11px 16px;
            border: 0;
            border-radius: 8px;
            background: #2563EB;
            color: white;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            font-size: 13px;
            white-space: nowrap;
        }

        .button:hover { background: #1D4ED8; }

        .button-secondary {
            background: #E2E8F0;
            color: #334155;
        }

        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 14px;
        }

        .table-container {
            overflow-x: auto;
            border: 1px solid #E2E8F0;
            border-radius: 13px;
            background: white;
        }

        table {
            width: 100%;
            min-width: 1000px;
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
            letter-spacing: .4px;
        }

        tbody tr:last-child td { border-bottom: 0; }

        .reference {
            color: #2563EB;
            font-weight: 800;
            text-decoration: none;
        }

        .reference:hover { text-decoration: underline; }

        .customer {
            color: #101D3A;
            font-weight: 700;
        }

        .secondary {
            margin-top: 5px;
            color: #94A3B8;
            font-size: 11px;
        }

        .amount {
            color: #101D3A;
            font-weight: 800;
            white-space: nowrap;
        }

        .status {
            display: inline-block;
            padding: 6px 9px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .pending { background: #FEF3C7; color: #92400E; }
        .processing { background: #DBEAFE; color: #1E40AF; }
        .paid, .succeeded { background: #DCFCE7; color: #166534; }
        .failed, .cancelled { background: #FEE2E2; color: #991B1B; }
        .refunded { background: #F3E8FF; color: #6B21A8; }
        .partially_refunded { background: #FFEDD5; color: #9A3412; }

        .method {
            color: #475569;
            font-weight: 600;
        }

        .empty {
            padding: 55px 20px;
            text-align: center;
            color: #64748B;
        }

        .empty strong {
            display: block;
            margin-bottom: 10px;
            color: #101D3A;
            font-size: 18px;
        }

        .pagination {
            padding: 18px 20px;
            border-top: 1px solid #E2E8F0;
            font-size: 13px;
        }

        .pagination svg {
            width: 16px !important;
            height: 16px !important;
        }

        .pagination a, .pagination span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 32px;
            min-height: 32px;
            padding: 6px 10px;
        }

        @media(max-width: 1200px) {
            .filters { grid-template-columns: repeat(3, 1fr); }
            .stats { grid-template-columns: repeat(2, 1fr); }
        }

        @media(max-width: 650px) {
            main { margin-top: 25px; padding: 0 14px; }
            h1 { font-size: 23px; }
            .filters { grid-template-columns: 1fr; padding: 15px; }
            .stats { gap: 10px; }
            .stat { padding: 15px; }
            .stat-value { font-size: 20px; }
            .toolbar { align-items: flex-start; flex-direction: column; }
        }
    </style>
</head>

<body>

@include('admin.partials.navigation')

<main>
    <div class="heading">
        <h1>Gestion des paiements</h1>
        <p class="subtitle">
            Suivez les encaissements, les paiements en attente et l'historique des transactions.
        </p>
    </div>

    <div class="stats">
        <div class="stat">
            <div class="stat-label">TOTAL DES PAIEMENTS</div>
            <div class="stat-value">{{ number_format($stats['total'], 0, ',', ' ') }}</div>
            <div class="stat-detail">Tous statuts confondus</div>
        </div>

        <div class="stat">
            <div class="stat-label">PAIEMENTS ENCAISSÉS</div>
            <div class="stat-value">{{ number_format($stats['paid_amount'], 0, ',', ' ') }} GNF</div>
            <div class="stat-detail">{{ number_format($stats['paid_count'], 0, ',', ' ') }} paiement(s)</div>
        </div>

        <div class="stat">
            <div class="stat-label">MONTANT EN ATTENTE</div>
            <div class="stat-value">{{ number_format($stats['pending_amount'], 0, ',', ' ') }} GNF</div>
            <div class="stat-detail">{{ number_format($stats['pending_count'], 0, ',', ' ') }} paiement(s)</div>
        </div>

        <div class="stat">
            <div class="stat-label">PAIEMENTS ÉCHOUÉS</div>
            <div class="stat-value">{{ number_format($stats['failed_count'], 0, ',', ' ') }}</div>
            <div class="stat-detail">Paiements non aboutis</div>
        </div>
    </div>

    <form method="GET" action="{{ route('admin.payments.index') }}" class="filters">
        <input
            type="search"
            name="search"
            value="{{ request('search') }}"
            placeholder="Référence, commande, client..."
        >

        <select name="status">
            <option value="">Tous les statuts</option>
            @foreach($statuses as $status)
                <option value="{{ $status }}" @selected(request('status') === $status)>
                    @switch($status)
                        @case('pending') En attente @break
                        @case('processing') En traitement @break
                        @case('paid') Payé @break
                        @case('failed') Échoué @break
                        @case('cancelled') Annulé @break
                        @case('refunded') Remboursé @break
                        @case('partially_refunded') Partiellement remboursé @break
                    @endswitch
                </option>
            @endforeach
        </select>

        <select name="payment_method">
            <option value="">Toutes les méthodes</option>
            @foreach($methods as $method)
                <option value="{{ $method }}" @selected(request('payment_method') === $method)>
                    Paiement à la livraison
                </option>
            @endforeach
        </select>

        <input type="date" name="date_from" value="{{ request('date_from') }}" aria-label="Date de début">
        <input type="date" name="date_to" value="{{ request('date_to') }}" aria-label="Date de fin">

        <button type="submit" class="button">Filtrer</button>

        <a href="{{ route('admin.payments.index') }}" class="button button-secondary">
            Réinitialiser
        </a>
    </form>

    <div class="toolbar">
        <span class="subtitle">
            {{ $payments->total() }} paiement(s) trouvé(s)
        </span>
        <span class="subtitle">
            Page {{ $payments->currentPage() }} sur {{ $payments->lastPage() }}
        </span>
    </div>

    <div class="table-container">
        @if($payments->isNotEmpty())
            <table>
                <thead>
                    <tr>
                        <th>Commande</th>
                        <th>Client</th>
                        <th>Date</th>
                        <th>Méthode</th>
                        <th>Montant</th>
                        <th>Statut</th>
                        <th>Référence paiement</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($payments as $payment)
                        <tr>
                            <td>
                                <a href="{{ route('admin.payments.show', $payment->id) }}" class="reference">
                                    {{ $payment->order?->order_number ?? 'Commande indisponible' }}
                                </a>
                                <div class="secondary">
                                    Paiement #{{ $payment->id }}
                                </div>
                            </td>

                            <td>
                                <div class="customer">
                                    {{ $payment->order?->customer_name ?? 'Client indisponible' }}
                                </div>
                                <div class="secondary">
                                    {{ $payment->order?->customer_phone ?? '—' }}
                                </div>
                            </td>

                            <td>
                                {{ $payment->created_at?->format('d/m/Y') ?? '—' }}
                                <div class="secondary">
                                    {{ $payment->created_at?->format('H:i') ?? '' }}
                                </div>
                            </td>

                            <td class="method">
                                @if($payment->payment_method === 'cash_on_delivery')
                                    Espèces à la livraison
                                @else
                                    {{ $payment->payment_method }}
                                @endif
                            </td>

                            <td class="amount">
                                {{ number_format($payment->amount, 0, ',', ' ') }}
                                {{ $payment->currency }}
                            </td>

                            <td>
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
                            </td>

                            <td>{{ $payment->payment_reference ?: '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="pagination">
                {{ $payments->links() }}
            </div>
        @else
            <div class="empty">
                <strong>Aucun paiement trouvé</strong>
                Modifiez vos critères de recherche ou réinitialisez les filtres.
            </div>
        @endif
    </div>
</main>

</body>
</html>
