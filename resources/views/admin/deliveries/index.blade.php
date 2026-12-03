<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des livraisons | HAIDARAELECTRO</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: #F1F5F9;
            color: #1E293B;
            font-family: Arial, sans-serif;
        }

        main {
            max-width: 1550px;
            margin: 35px auto;
            padding: 0 24px 40px;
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

        .heading { margin-bottom: 25px; }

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
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            white-space: nowrap;
        }

        .button-secondary {
            background: #E2E8F0;
            color: #334155;
        }

        .table-card {
            overflow: hidden;
            border: 1px solid #E2E8F0;
            border-radius: 13px;
            background: white;
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding: 20px;
            border-bottom: 1px solid #E2E8F0;
        }

        .table-header h2 {
            margin: 0;
            color: #101D3A;
            font-size: 17px;
        }

        .table-wrap { overflow-x: auto; }

        table {
            width: 100%;
            border-collapse: collapse;
            white-space: nowrap;
        }

        th {
            padding: 14px 16px;
            background: #F8FAFC;
            color: #64748B;
            text-align: left;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .4px;
        }

        td {
            padding: 15px 16px;
            border-top: 1px solid #F1F5F9;
            font-size: 13px;
            vertical-align: middle;
        }

        tbody tr:hover { background: #F8FAFC; }

        .primary-text {
            color: #101D3A;
            font-weight: 700;
        }

        .secondary-text {
            margin-top: 5px;
            color: #64748B;
            font-size: 11px;
        }

        .status {
            display: inline-block;
            padding: 7px 10px;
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

        .details-link {
            color: #2563EB;
            font-weight: 700;
            text-decoration: none;
        }

        .details-link:hover { text-decoration: underline; }

        .empty {
            padding: 55px 20px;
            color: #64748B;
            text-align: center;
        }

        .pagination {
            padding: 18px 20px;
            border-top: 1px solid #E2E8F0;
        }

        @media (max-width: 1100px) {
            .filters { grid-template-columns: repeat(3, 1fr); }
            .stats { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 650px) {
            main { margin: 22px auto; padding: 0 13px 30px; }
            h1 { font-size: 23px; }
            .stats { gap: 10px; }
            .stat { padding: 15px; }
            .stat-value { font-size: 22px; }
            .filters { grid-template-columns: 1fr 1fr; padding: 14px; }
            .filters .search-field { grid-column: 1 / -1; }
            .table-header { align-items: flex-start; flex-direction: column; }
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
        'failed' => 'Échec',
        'returned' => 'Retournée',
        'cancelled' => 'Annulée',
    ];
@endphp

<main>
    <div class="heading">
        <h1>Gestion des livraisons</h1>
        <p class="subtitle">Suivez les expéditions, les transporteurs et les livraisons clients.</p>
    </div>

    <section class="stats">
        <div class="stat">
            <div class="stat-label">TOTAL DES LIVRAISONS</div>
            <div class="stat-value">{{ number_format($stats['total'], 0, ',', ' ') }}</div>
        </div>

        <div class="stat">
            <div class="stat-label">EN ATTENTE</div>
            <div class="stat-value">{{ number_format($stats['pending'], 0, ',', ' ') }}</div>
        </div>

        <div class="stat">
            <div class="stat-label">EN PRÉPARATION</div>
            <div class="stat-value">{{ number_format($stats['preparing'], 0, ',', ' ') }}</div>
        </div>

        <div class="stat">
            <div class="stat-label">EN TRANSIT</div>
            <div class="stat-value">{{ number_format($stats['in_transit'], 0, ',', ' ') }}</div>
        </div>

        <div class="stat">
            <div class="stat-label">LIVRÉES</div>
            <div class="stat-value">{{ number_format($stats['delivered'], 0, ',', ' ') }}</div>
        </div>

        <div class="stat">
            <div class="stat-label">ÉCHECS</div>
            <div class="stat-value">{{ number_format($stats['failed'], 0, ',', ' ') }}</div>
        </div>

        <div class="stat">
            <div class="stat-label">ANNULÉES</div>
            <div class="stat-value">{{ number_format($stats['cancelled'], 0, ',', ' ') }}</div>
        </div>
    </section>

    <form method="GET" action="{{ route('admin.deliveries.index') }}" class="filters">
        <input
            class="search-field"
            type="search"
            name="search"
            value="{{ request('search') }}"
            placeholder="N° livraison, commande, client, téléphone..."
        >

        <select name="status">
            <option value="">Tous les statuts</option>
            @foreach($statuses as $status)
                <option value="{{ $status }}" @selected(request('status') === $status)>
                    {{ $statusLabels[$status] ?? $status }}
                </option>
            @endforeach
        </select>

        <select name="delivery_method">
            <option value="">Tous les modes</option>
            @foreach($methods as $method)
                <option value="{{ $method }}" @selected(request('delivery_method') === $method)>
                    {{ ucfirst(str_replace('_', ' ', $method)) }}
                </option>
            @endforeach
        </select>

        <input type="date" name="date_from" value="{{ request('date_from') }}" aria-label="Date de début">
        <input type="date" name="date_to" value="{{ request('date_to') }}" aria-label="Date de fin">

        <button type="submit" class="button">Filtrer</button>
        <a href="{{ route('admin.deliveries.index') }}" class="button button-secondary">Réinitialiser</a>
    </form>

    <section class="table-card">
        <div class="table-header">
            <h2>Liste des livraisons</h2>
            <span class="subtitle">{{ $deliveries->total() }} résultat(s)</span>
        </div>

        @if($deliveries->count())
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Livraison</th>
                            <th>Commande</th>
                            <th>Destinataire</th>
                            <th>Destination</th>
                            <th>Transporteur</th>
                            <th>Suivi</th>
                            <th>Statut</th>
                            <th>Date</th>
                            <th>Détails</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($deliveries as $delivery)
                            <tr>
                                <td>
                                    <div class="primary-text">{{ $delivery->delivery_number }}</div>
                                    <div class="secondary-text">
                                        {{ ucfirst(str_replace('_', ' ', $delivery->delivery_method ?? 'standard')) }}
                                    </div>
                                </td>

                                <td>
                                    <div class="primary-text">
                                        {{ $delivery->order?->order_number ?? '—' }}
                                    </div>
                                    <div class="secondary-text">
                                        {{ $delivery->order?->status ?? '—' }}
                                    </div>
                                </td>

                                <td>
                                    <div class="primary-text">{{ $delivery->recipient_name }}</div>
                                    <div class="secondary-text">{{ $delivery->recipient_phone }}</div>
                                </td>

                                <td>
                                    <div class="primary-text">{{ $delivery->city }}</div>
                                    <div class="secondary-text">{{ $delivery->country }}</div>
                                </td>

                                <td>{{ $delivery->carrier ?: 'Non renseigné' }}</td>

                                <td>{{ $delivery->tracking_number ?: '—' }}</td>

                                <td>
                                    <span class="status {{ $delivery->status }}">
                                        {{ $statusLabels[$delivery->status] ?? $delivery->status }}
                                    </span>
                                </td>

                                <td>{{ $delivery->created_at?->format('d/m/Y H:i') }}</td>

                                <td>
                                    <a class="details-link"
                                       href="{{ route('admin.deliveries.show', $delivery->id) }}">
                                        Consulter →
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="pagination">
                {{ $deliveries->links() }}
            </div>
        @else
            <div class="empty">
                <h3>Aucune livraison trouvée</h3>
                <p>Modifiez vos filtres ou consultez les commandes existantes.</p>
            </div>
        @endif
    </section>
</main>

</body>
</html>
