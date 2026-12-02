<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marques | Administration HAIDARAELECTRO</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: #F1F5F9;
            color: #1E293B;
            font-family: Arial, sans-serif;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 18px 5%;
            background: #101D3A;
            color: white;
        }

        .brand {
            font-size: 20px;
            font-weight: 900;
            text-decoration: none;
            color: white;
        }

        .brand span { color: #60A5FA; }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .header-actions a {
            color: #DBEAFE;
            text-decoration: none;
            font-size: 14px;
        }

        header button {
            padding: 10px 15px;
            border: 1px solid #64748B;
            border-radius: 8px;
            background: transparent;
            color: white;
            cursor: pointer;
        }

        main {
            max-width: 1400px;
            margin: 35px auto;
            padding: 0 24px;
        }

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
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

        .button {
            display: inline-block;
            padding: 12px 18px;
            border: 0;
            border-radius: 9px;
            background: #2563EB;
            color: white;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        .button:hover { background: #1D4ED8; }

        .alert {
            padding: 14px 18px;
            margin-bottom: 20px;
            border-radius: 9px;
            background: #DCFCE7;
            color: #166534;
        }

        .errors {
            padding: 14px 18px;
            margin-bottom: 20px;
            border-radius: 9px;
            background: #FEE2E2;
            color: #991B1B;
        }

        .filters {
            display: grid;
            grid-template-columns: 2fr 1fr auto;
            gap: 12px;
            padding: 20px;
            margin-bottom: 20px;
            border: 1px solid #E2E8F0;
            border-radius: 14px;
            background: white;
        }

        input, select {
            width: 100%;
            min-width: 0;
            padding: 12px;
            border: 1px solid #CBD5E1;
            border-radius: 8px;
            background: white;
            color: #1E293B;
            font-size: 14px;
        }

        input:focus, select:focus {
            outline: 2px solid #BFDBFE;
            border-color: #2563EB;
        }

        .table-container {
            overflow-x: auto;
            border: 1px solid #E2E8F0;
            border-radius: 14px;
            background: white;
        }

        table {
            width: 100%;
            min-width: 850px;
            border-collapse: collapse;
        }

        th, td {
            padding: 16px;
            border-bottom: 1px solid #E2E8F0;
            text-align: left;
            font-size: 13px;
        }

        th {
            background: #F8FAFC;
            color: #64748B;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        tbody tr:last-child td { border-bottom: 0; }

        .brand-cell {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-logo {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            flex-shrink: 0;
            overflow: hidden;
            border: 1px solid #E2E8F0;
            border-radius: 9px;
            background: #F8FAFC;
            color: #2563EB;
            font-size: 17px;
            font-weight: 800;
        }

        .brand-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .brand-name {
            color: #101D3A;
            font-weight: 700;
        }

        .slug {
            margin-top: 5px;
            color: #94A3B8;
            font-size: 12px;
        }

        .count {
            color: #2563EB;
            font-weight: 700;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .status-active {
            background: #DCFCE7;
            color: #166534;
        }

        .status-inactive {
            background: #FEE2E2;
            color: #991B1B;
        }

        .actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .edit-link {
            color: #2563EB;
            font-weight: 700;
            text-decoration: none;
        }

        .toggle-button {
            padding: 7px 10px;
            border: 1px solid #CBD5E1;
            border-radius: 7px;
            background: #F8FAFC;
            color: #334155;
            cursor: pointer;
            font-size: 12px;
        }

        .toggle-button:hover { background: #E2E8F0; }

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
            padding: 20px;
            border-top: 1px solid #E2E8F0;
        }

        @media (max-width: 700px) {
            header { padding: 16px 5%; }
            .brand { font-size: 16px; }
            .header-actions { gap: 10px; }
            .header-actions a { font-size: 12px; }
            main { margin-top: 25px; padding: 0 14px; }
            .page-heading {
                align-items: flex-start;
                flex-direction: column;
            }
            h1 { font-size: 23px; }
            .filters {
                grid-template-columns: 1fr;
                padding: 15px;
            }
        }
    </style>
</head>

<body>
    @include('admin.partials.navigation')
    <header>
        <a href="{{ route('admin.dashboard') }}" class="brand">
            HAIDARA<span>ELECTRO</span>
        </a>

        <div class="header-actions">
            <a href="{{ route('admin.dashboard') }}">Tableau de bord</a>

            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit">Déconnexion</button>
            </form>
        </div>
    </header>

    <main>
        <div class="page-heading">
            <div>
                <h1>Gestion des marques</h1>
                <p class="subtitle">
                    Gérez les marques proposées dans votre boutique HAIDARAELECTRO.
                </p>
            </div>

            <a href="{{ route('admin.brands.create') }}" class="button">
                + Ajouter une marque
            </a>
        </div>

        @if (session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="errors">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="GET" action="{{ route('admin.brands.index') }}" class="filters">
            <input
                type="search"
                name="search"
                value="{{ request('search') }}"
                placeholder="Rechercher une marque..."
            >

            <select name="status">
                <option value="">Tous les statuts</option>
                <option value="1" @selected(request('status') === '1')>
                    Actives
                </option>
                <option value="0" @selected(request('status') === '0')>
                    Inactives
                </option>
            </select>

            <button type="submit" class="button">Filtrer</button>
        </form>

        <div class="table-container">
            @if ($brands->isNotEmpty())
                <table>
                    <thead>
                        <tr>
                            <th>Marque</th>
                            <th>Produits associés</th>
                            <th>Ordre d'affichage</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($brands as $brand)
                            <tr>
                                <td>
                                    <div class="brand-cell">
                                        <div class="brand-logo">
                                            @if ($brand->logo)
                                                <img
                                                    src="{{ asset('storage/' . $brand->logo) }}"
                                                    alt="{{ $brand->name }}"
                                                >
                                            @else
                                                {{ strtoupper(substr($brand->name, 0, 1)) }}
                                            @endif
                                        </div>

                                        <div>
                                            <div class="brand-name">
                                                {{ $brand->name }}
                                            </div>
                                            <div class="slug">
                                                {{ $brand->slug }}
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <td class="count">
                                    {{ $brand->products_count }}
                                </td>

                                <td>{{ $brand->sort_order }}</td>

                                <td>
                                    @if ($brand->is_active)
                                        <span class="status status-active">
                                            Active
                                        </span>
                                    @else
                                        <span class="status status-inactive">
                                            Inactive
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <div class="actions">
                                        <a
                                            href="{{ route('admin.brands.edit', $brand) }}"
                                            class="edit-link"
                                        >
                                            Modifier
                                        </a>

                                        <form
                                            method="POST"
                                            action="{{ route('admin.brands.toggle', $brand) }}"
                                            onsubmit="return confirm('Confirmer le changement de statut de cette marque ?');"
                                        >
                                            @csrf

                                            <button type="submit" class="toggle-button">
                                                {{ $brand->is_active ? 'Désactiver' : 'Activer' }}
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="pagination">
                    {{ $brands->links() }}
                </div>
            @else
                <div class="empty">
                    <strong>Aucune marque trouvée</strong>

                    @if (request()->hasAny(['search', 'status']))
                        Aucun résultat ne correspond à vos critères de recherche.
                    @else
                        Votre catalogue ne contient pas encore de marque.
                        Ajoutez votre première marque.
                    @endif
                </div>
            @endif
        </div>
    </main>
</body>
</html>
