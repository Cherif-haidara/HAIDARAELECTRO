<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produits | Administration HAIDARAELECTRO</title>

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

        .button-secondary {
            background: #E2E8F0;
            color: #334155;
        }

        .button-secondary:hover { background: #CBD5E1; }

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
            grid-template-columns: 2fr 1fr 1fr 1fr auto;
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

        .product-name {
            color: #101D3A;
            font-weight: 700;
        }

        .sku {
            margin-top: 5px;
            color: #94A3B8;
            font-size: 12px;
        }

        .price {
            color: #2563EB;
            font-weight: 700;
            white-space: nowrap;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .status-published { background: #DCFCE7; color: #166534; }
        .status-draft { background: #FEF3C7; color: #92400E; }
        .status-archived { background: #E2E8F0; color: #475569; }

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

        .archive-button {
            padding: 7px 10px;
            border: 1px solid #FECACA;
            border-radius: 7px;
            background: #FEF2F2;
            color: #B91C1C;
            cursor: pointer;
            font-size: 12px;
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
            padding: 20px;
            border-top: 1px solid #E2E8F0;
        }

        @media (max-width: 950px) {
            .filters { grid-template-columns: 1fr 1fr; }
        }

        @media (max-width: 600px) {
            header { padding: 16px 5%; }
            .brand { font-size: 16px; }
            .header-actions { gap: 10px; }
            .header-actions a { font-size: 12px; }
            main { margin-top: 25px; padding: 0 14px; }
            .page-heading { align-items: flex-start; flex-direction: column; }
            h1 { font-size: 23px; }
            .filters { grid-template-columns: 1fr; padding: 15px; }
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
                <h1>Catalogue des produits</h1>
                <p class="subtitle">
                    Gérez les produits de votre boutique HAIDARAELECTRO.
                </p>
            </div>

            <a href="{{ route('admin.products.create') }}" class="button">
                + Ajouter un produit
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

        <form method="GET" action="{{ route('admin.products.index') }}" class="filters">
            <input
                type="search"
                name="search"
                value="{{ request('search') }}"
                placeholder="Rechercher un produit ou un SKU..."
            >

            <select name="category_id">
                <option value="">Toutes les catégories</option>
                @foreach ($categories as $category)
                    <option
                        value="{{ $category->id }}"
                        @selected((string) request('category_id') === (string) $category->id)
                    >
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>

            <select name="brand_id">
                <option value="">Toutes les marques</option>
                @foreach ($brands as $brand)
                    <option
                        value="{{ $brand->id }}"
                        @selected((string) request('brand_id') === (string) $brand->id)
                    >
                        {{ $brand->name }}
                    </option>
                @endforeach
            </select>

            <select name="status">
                <option value="">Tous les statuts</option>
                <option value="published" @selected(request('status') === 'published')>
                    Publiés
                </option>
                <option value="draft" @selected(request('status') === 'draft')>
                    Brouillons
                </option>
                <option value="archived" @selected(request('status') === 'archived')>
                    Archivés
                </option>
            </select>

            <button type="submit" class="button">Filtrer</button>
        </form>

        <div class="table-container">
            @if ($products->isNotEmpty())
                <table>
                    <thead>
                        <tr>
                            <th>Produit</th>
                            <th>Catégorie</th>
                            <th>Marque</th>
                            <th>Prix de vente</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($products as $product)
                            <tr>
                                <td>
                                    <div style="display:flex;align-items:center;gap:12px">
                                        @if ($product->primaryImage)
                                            <img
                                                src="{{ asset('storage/' . $product->primaryImage->image_path) }}"
                                                alt="{{ $product->name }}"
                                                loading="lazy"
                                                style="width:55px;height:55px;object-fit:contain;border:1px solid #E2E8F0;border-radius:8px;background:#fff;padding:4px"
                                            >
                                        @else
                                            <div style="width:55px;height:55px;display:flex;align-items:center;justify-content:center;border:1px solid #E2E8F0;border-radius:8px;background:#F8FAFC;color:#94A3B8;font-size:10px">
                                                Sans photo
                                            </div>
                                        @endif

                                        <div>
                                            <div class="product-name">{{ $product->name }}</div>
                                            <div class="sku">SKU : {{ $product->sku }}</div>
                                        </div>
                                    </div>
                                </td>

                                <td>{{ $product->category?->name ?? '—' }}</td>

                                <td>{{ $product->brand?->name ?? '—' }}</td>

                                <td class="price">
                                    {{ number_format((int) $product->selling_price, 0, ',', ' ') }} GNF
                                </td>

                                <td>
                                    <span class="status status-{{ $product->status }}">
                                        @switch($product->status)
                                            @case('published')
                                                Publié
                                                @break
                                            @case('draft')
                                                Brouillon
                                                @break
                                            @case('archived')
                                                Archivé
                                                @break
                                        @endswitch
                                    </span>
                                </td>

                                <td>
                                    <div class="actions">
                                        <a
                                            href="{{ route('admin.products.edit', $product) }}"
                                            class="edit-link"
                                        >
                                            Modifier
                                        </a>

                                        @if ($product->status !== 'archived')
                                            <form
                                                method="POST"
                                                action="{{ route('admin.products.destroy', $product) }}"
                                                onsubmit="return confirm('Archiver ce produit ? Son historique de stock sera conservé.');"
                                            >
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="archive-button">
                                                    Archiver
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="pagination">
                    {{ $products->links() }}
                </div>
            @else
                <div class="empty">
                    <strong>Aucun produit trouvé</strong>
                    @if (request()->hasAny(['search', 'category_id', 'brand_id', 'status']))
                        Aucun résultat ne correspond à vos critères de recherche.
                    @else
                        Votre catalogue est encore vide. Ajoutez votre premier produit.
                    @endif
                </div>
            @endif
        </div>
    </main>
</body>
</html>
