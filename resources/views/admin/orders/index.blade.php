<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Commandes | Administration HAIDARAELECTRO</title>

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

        .heading {
            margin-bottom: 25px;
        }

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
            grid-template-columns: repeat(3, 1fr);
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
            font-size: 27px;
            font-weight: 800;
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
            min-width: 1050px;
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

        .order-number {
            color: #2563EB;
            font-weight: 800;
        }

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

        .pending, .awaiting_shipping_fee { background: #FEF3C7; color: #92400E; }
        .awaiting_customer_confirmation { background: #FCE7F3; color: #9D174D; }
        .confirmed, .processing { background: #DBEAFE; color: #1E40AF; }
        .shipped { background: #E0E7FF; color: #4338CA; }
        .delivered, .paid { background: #DCFCE7; color: #166534; }
        .cancelled, .failed { background: #FEE2E2; color: #991B1B; }
        .partially_paid, .partially_refunded { background: #FFEDD5; color: #9A3412; }
        .refunded { background: #F3E8FF; color: #6B21A8; }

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

        @media(max-width: 1100px) {
            .filters { grid-template-columns: repeat(3, 1fr); }
            .stats { grid-template-columns: repeat(2, 1fr); }
        }

        @media(max-width: 650px) {
            main { margin-top: 25px; padding: 0 14px; }
            h1 { font-size: 23px; }
            .filters { grid-template-columns: 1fr; padding: 15px; }
            .stats { gap: 10px; }
            .stat { padding: 15px; }
            .stat-value { font-size: 23px; }
            .toolbar { align-items: flex-start; flex-direction: column; }
        }
    </style>
</head>
<body>

@include('admin.partials.navigation')

<main>
    <div class="heading">
        <h1>Gestion des commandes</h1>
        <p class="subtitle">
            Consultez les commandes clients, leurs montants et leurs états de paiement.
        </p>
    </div>

    <div class="stats">
        <div class="stat">
            <div class="stat-label">TOTAL DES COMMANDES</div>
            <div class="stat-value">{{ number_format($stats['total'], 0, ',', ' ') }}</div>
        </div>

        <div class="stat">
            <div class="stat-label">DEVIS À CALCULER</div>
            <div class="stat-value">{{ number_format($stats['awaiting_shipping_fee'], 0, ',', ' ') }}</div>
        </div>

        <div class="stat">
            <div class="stat-label">DEVIS EN ATTENTE DU CLIENT</div>
            <div class="stat-value">{{ number_format($stats['awaiting_customer_confirmation'], 0, ',', ' ') }}</div>
        </div>

        <div class="stat">
            <div class="stat-label">EN ATTENTE</div>
            <div class="stat-value">{{ number_format($stats['pending'], 0, ',', ' ') }}</div>
        </div>

        <div class="stat">
            <div class="stat-label">EN TRAITEMENT</div>
            <div class="stat-value">{{ number_format($stats['processing'], 0, ',', ' ') }}</div>
        </div>

        <div class="stat">
            <div class="stat-label">LIVRÉES</div>
            <div class="stat-value">{{ number_format($stats['delivered'], 0, ',', ' ') }}</div>
        </div>
    </div>

    <form method="GET" action="{{ route('admin.orders.index') }}" class="filters">
        <input
            type="search"
            name="search"
            value="{{ request('search') }}"
            placeholder="Référence, client, téléphone..."
        >

        <select name="status">
            <option value="">Tous les statuts</option>
            @foreach($statuses as $status)
                <option value="{{ $status }}" @selected(request('status') === $status)>
                    @switch($status)
                        @case('awaiting_shipping_fee') Frais de livraison à calculer @break
                        @case('awaiting_customer_confirmation') En attente de réponse du client @break
                        @case('pending') En attente @break
                        @case('confirmed') Confirmée @break
                        @case('processing') En traitement @break
                        @case('shipped') Expédiée @break
                        @case('delivered') Livrée @break
                        @case('cancelled') Annulée @break
                    @endswitch
                </option>
            @endforeach
        </select>

        <select name="payment_status">
            <option value="">Tous les paiements</option>
            @foreach($paymentStatuses as $paymentStatus)
                <option value="{{ $paymentStatus }}" @selected(request('payment_status') === $paymentStatus)>
                    @switch($paymentStatus)
                        @case('pending') En attente @break
                        @case('partially_paid') Partiellement payé @break
                        @case('paid') Payé @break
                        @case('failed') Échoué @break
                        @case('refunded') Remboursé @break
                        @case('partially_refunded') Partiellement remboursé @break
                    @endswitch
                </option>
            @endforeach
        </select>

        <input type="date" name="date_from" value="{{ request('date_from') }}" aria-label="Date de début">

        <input type="date" name="date_to" value="{{ request('date_to') }}" aria-label="Date de fin">

        <button type="submit" class="button">Filtrer</button>

        <a href="{{ route('admin.orders.index') }}" class="button button-secondary">
            Réinitialiser
        </a>
    </form>

    <div class="toolbar">
        <span class="subtitle">
            {{ $orders->total() }} commande(s) trouvée(s)
        </span>
        <span class="subtitle">
            Page {{ $orders->currentPage() }} sur {{ $orders->lastPage() }}
        </span>
    </div>

    <div class="table-container">
        @if($orders->isNotEmpty())
            <table>
                <thead>
                    <tr>
                        <th>Référence</th>
                        <th>Client</th>
                        <th>Date</th>
                        <th>Articles</th>
                        <th>Montant total</th>
                        <th>Statut commande</th>
                        <th>Statut paiement</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($orders as $order)
                        <tr>
                            <td>
                                <a
                                    href="{{ route('admin.orders.show', $order->id) }}"
                                    class="order-number"
                                    style="text-decoration:none;"
                                >
                                    {{ $order->order_number }}
                                </a>
                            </td>

                            <td>
                                <div class="customer">{{ $order->customer_name }}</div>
                                <div class="secondary">{{ $order->customer_phone }}</div>
                                @if($order->customer_email)
                                    <div class="secondary">{{ $order->customer_email }}</div>
                                @endif
                            </td>

                            <td>
                                {{ $order->created_at?->format('d/m/Y') }}
                                <div class="secondary">
                                    {{ $order->created_at?->format('H:i') }}
                                </div>
                            </td>

                            <td>{{ $order->items_count }}</td>

                            <td class="amount">
                                {{ number_format($order->grand_total, 0, ',', ' ') }}
                                {{ $order->currency }}
                            </td>

                            <td>
                                <span class="status {{ $order->status }}">
                                    @switch($order->status)
                                        @case('awaiting_shipping_fee') Frais de livraison à calculer @break
                                        @case('awaiting_customer_confirmation') En attente de réponse du client @break
                                        @case('pending') En attente @break
                                        @case('confirmed') Confirmée @break
                                        @case('processing') En traitement @break
                                        @case('shipped') Expédiée @break
                                        @case('delivered') Livrée @break
                                        @case('cancelled') Annulée @break
                                        @default {{ $order->status }}
                                    @endswitch
                                </span>
                            </td>

                            <td>
                                <span class="status {{ $order->payment_status }}">
                                    @switch($order->payment_status)
                                        @case('pending') En attente @break
                                        @case('partially_paid') Partiellement payé @break
                                        @case('paid') Payé @break
                                        @case('failed') Échoué @break
                                        @case('refunded') Remboursé @break
                                        @case('partially_refunded') Partiellement remboursé @break
                                        @default {{ $order->payment_status }}
                                    @endswitch
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="pagination">
                {{ $orders->links() }}
            </div>
        @else
            <div class="empty">
                <strong>Aucune commande trouvée</strong>
                Modifiez vos critères de recherche ou réinitialisez les filtres.
            </div>
        @endif
    </div>
</main>

</body>
</html>
