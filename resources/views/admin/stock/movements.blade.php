<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historique du stock | HAIDARAELECTRO</title>
    <style>
        * { box-sizing:border-box; }
        body { margin:0; background:#F1F5F9; color:#1E293B; font-family:Arial,sans-serif; }
        main { max-width:1500px; margin:35px auto; padding:0 24px; }
        .heading { display:flex; justify-content:space-between; align-items:center; gap:20px; margin-bottom:25px; }
        h1 { margin:0 0 8px; color:#101D3A; font-size:28px; }
        .subtitle { margin:0; color:#64748B; font-size:14px; }
        .button { display:inline-block; padding:11px 16px; border:0; border-radius:8px; background:#2563EB; color:white; font-weight:700; text-decoration:none; cursor:pointer; font-size:13px; }
        .button:hover { background:#1D4ED8; }
        .warehouse { margin-bottom:20px; padding:14px 18px; border:1px solid #BFDBFE; border-radius:10px; background:#EFF6FF; color:#1E40AF; font-size:13px; }
        .filters { display:grid; grid-template-columns:2fr 1fr auto; gap:12px; padding:18px; margin-bottom:20px; border:1px solid #E2E8F0; border-radius:13px; background:white; }
        input,select { width:100%; min-width:0; padding:11px 12px; border:1px solid #CBD5E1; border-radius:8px; background:white; color:#1E293B; font-size:13px; }
        input:focus,select:focus { outline:2px solid #BFDBFE; border-color:#2563EB; }
        .table-container { overflow-x:auto; border:1px solid #E2E8F0; border-radius:13px; background:white; }
        table { width:100%; min-width:950px; border-collapse:collapse; }
        th,td { padding:15px; border-bottom:1px solid #E2E8F0; text-align:left; font-size:13px; }
        th { background:#F8FAFC; color:#64748B; font-size:11px; text-transform:uppercase; letter-spacing:.4px; }
        tbody tr:last-child td { border-bottom:0; }
        .product-name { color:#101D3A; font-weight:700; }
        .sku,.muted { margin-top:5px; color:#94A3B8; font-size:11px; }
        .type { display:inline-block; padding:6px 9px; border-radius:20px; font-size:11px; font-weight:700; }
        .type-in,.type-adjustment_in { background:#DCFCE7; color:#166534; }
        .type-out,.type-adjustment_out { background:#FEE2E2; color:#991B1B; }
        .quantity-in { color:#15803D; font-weight:800; }
        .quantity-out { color:#B91C1C; font-weight:800; }
        .empty { padding:50px 20px; text-align:center; color:#64748B; }
        .pagination { padding:16px 20px; border-top:1px solid #E2E8F0; font-size:13px; }
        .pagination svg { width:16px!important; height:16px!important; }
        .pagination a,.pagination span { display:inline-flex; align-items:center; justify-content:center; min-width:32px; min-height:32px; padding:6px 10px; }
        @media(max-width:750px) {
            main { margin-top:25px; padding:0 14px; }
            .heading { align-items:flex-start; flex-direction:column; }
            h1 { font-size:23px; }
            .filters { grid-template-columns:1fr; }
        }
    </style>
</head>
<body>
    @include('admin.partials.navigation')

    <main>
        <div class="heading">
            <div>
                <h1>Historique des mouvements</h1>
                <p class="subtitle">Consultez les entrées, sorties et corrections enregistrées dans votre entrepôt.</p>
            </div>
            <a href="{{ route('admin.stock.index') }}" class="button">Retour au stock</a>
        </div>

        <div class="warehouse">
            <strong>Entrepôt :</strong> {{ $warehouse->name }}
            @if($warehouse->city)
                — {{ $warehouse->city }}
            @endif
        </div>

        <form method="GET" action="{{ route('admin.stock.movements') }}" class="filters">
            <input type="search" name="search" value="{{ request('search') }}"
                   placeholder="Rechercher un produit ou une référence...">

            <select name="type">
                <option value="">Tous les mouvements</option>
                <option value="in" @selected(request('type') === 'in')>Entrées</option>
                <option value="out" @selected(request('type') === 'out')>Sorties</option>
                <option value="adjustment_in" @selected(request('type') === 'adjustment_in')>Corrections positives</option>
                <option value="adjustment_out" @selected(request('type') === 'adjustment_out')>Corrections négatives</option>
            </select>

            <button type="submit" class="button">Filtrer</button>
        </form>

        <div class="table-container">
            @if($movements->isNotEmpty())
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Produit</th>
                            <th>Type</th>
                            <th>Quantité</th>
                            <th>Coût unitaire</th>
                            <th>Référence</th>
                            <th>Utilisateur</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($movements as $movement)
                            @php
                                $labels = [
                                    'in' => 'Entrée',
                                    'out' => 'Sortie',
                                    'adjustment_in' => 'Correction positive',
                                    'adjustment_out' => 'Correction négative',
                                ];

                                $isIncoming = in_array($movement->type, ['in', 'adjustment_in'], true);
                            @endphp
                            <tr>
                                <td>
                                    {{ $movement->occurred_at?->format('d/m/Y') }}
                                    <div class="muted">{{ $movement->occurred_at?->format('H:i') }}</div>
                                </td>
                                <td>
                                    <div class="product-name">{{ $movement->product?->name ?? 'Produit supprimé' }}</div>
                                    <div class="sku">Réf. : {{ $movement->product?->sku ?? '—' }}</div>
                                </td>
                                <td>
                                    <span class="type type-{{ $movement->type }}">
                                        {{ $labels[$movement->type] ?? $movement->type }}
                                    </span>
                                </td>
                                <td class="{{ $isIncoming ? 'quantity-in' : 'quantity-out' }}">
                                    {{ $isIncoming ? '+' : '−' }}{{ number_format($movement->quantity, 0, ',', ' ') }}
                                </td>
                                <td>
                                    {{ $movement->unit_cost !== null
                                        ? number_format($movement->unit_cost, 0, ',', ' ') . ' GNF'
                                        : '—' }}
                                </td>
                                <td>
                                    {{ $movement->reference_number ?: '—' }}
                                    @if($movement->notes)
                                        <div class="muted">{{ \Illuminate\Support\Str::limit($movement->notes, 65) }}</div>
                                    @endif
                                </td>
                                <td>{{ $movement->user?->name ?? 'Système' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="pagination">{{ $movements->links() }}</div>
            @else
                <div class="empty">
                    <strong>Aucun mouvement enregistré</strong><br>
                    Les entrées et sorties de stock apparaîtront ici après leur enregistrement.
                </div>
            @endif
        </div>
    </main>
</body>
</html>
