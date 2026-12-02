<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catégories | HAIDARAELECTRO</title>
    <style>
        * { box-sizing: border-box; }
        body { margin:0; background:#F1F5F9; color:#1E293B; font-family:Arial,sans-serif; }
        header { display:flex; justify-content:space-between; align-items:center; padding:18px 5%; background:#101D3A; color:white; }
        .brand { font-size:20px; font-weight:900; text-decoration:none; color:white; }
        .brand span { color:#60A5FA; }
        .header-actions { display:flex; align-items:center; gap:18px; }
        .header-actions a { color:#DBEAFE; text-decoration:none; font-size:14px; }
        header button { padding:10px 15px; border:1px solid #64748B; border-radius:8px; background:transparent; color:white; cursor:pointer; }
        main { max-width:1450px; margin:35px auto; padding:0 24px; }
        .page-heading { display:flex; justify-content:space-between; align-items:center; gap:20px; margin-bottom:25px; }
        h1 { margin:0 0 8px; color:#101D3A; font-size:28px; }
        .subtitle { margin:0; color:#64748B; font-size:14px; }
        .button { display:inline-block; padding:12px 18px; border:0; border-radius:9px; background:#2563EB; color:white; font-weight:700; text-decoration:none; cursor:pointer; font-size:14px; }
        .button:hover { background:#1D4ED8; }
        .alert,.errors { padding:14px 18px; margin-bottom:20px; border-radius:9px; font-size:13px; }
        .alert { background:#DCFCE7; color:#166534; }
        .errors { background:#FEE2E2; color:#991B1B; }
        .filters { display:grid; grid-template-columns:2fr 1fr 1fr auto; gap:12px; padding:20px; margin-bottom:20px; border:1px solid #E2E8F0; border-radius:14px; background:white; }
        input,select { width:100%; min-width:0; padding:12px; border:1px solid #CBD5E1; border-radius:8px; background:white; color:#1E293B; font-size:14px; }
        input:focus,select:focus { outline:2px solid #BFDBFE; border-color:#2563EB; }
        .table-container { overflow-x:auto; border:1px solid #E2E8F0; border-radius:14px; background:white; }
        table { width:100%; min-width:1000px; border-collapse:collapse; }
        th,td { padding:15px; border-bottom:1px solid #E2E8F0; text-align:left; font-size:13px; }
        th { background:#F8FAFC; color:#64748B; font-size:11px; text-transform:uppercase; letter-spacing:.5px; }
        tbody tr:last-child td { border-bottom:0; }
        .category-cell { display:flex; align-items:center; gap:12px; }
        .category-image { display:flex; align-items:center; justify-content:center; width:44px; height:44px; flex-shrink:0; overflow:hidden; border:1px solid #E2E8F0; border-radius:9px; background:#F8FAFC; color:#2563EB; font-weight:800; }
        .category-image img { width:100%; height:100%; object-fit:cover; }
        .category-name { color:#101D3A; font-weight:700; }
        .slug { margin-top:5px; color:#94A3B8; font-size:12px; }
        .child-name { padding-left:24px; }
        .type { display:inline-block; padding:5px 9px; border-radius:20px; background:#DBEAFE; color:#1D4ED8; font-size:11px; font-weight:700; }
        .type-child { background:#F1F5F9; color:#475569; }
        .count { color:#2563EB; font-weight:700; }
        .status { display:inline-block; padding:6px 10px; border-radius:20px; font-size:11px; font-weight:700; }
        .status-active { background:#DCFCE7; color:#166534; }
        .status-inactive { background:#FEE2E2; color:#991B1B; }
        .actions { display:flex; align-items:center; gap:12px; }
        .edit-link { color:#2563EB; font-weight:700; text-decoration:none; }
        .toggle-button,.delete-button { padding:7px 10px; border:1px solid #CBD5E1; border-radius:7px; background:#F8FAFC; color:#334155; cursor:pointer; font-size:12px; }
        .delete-button { border-color:#FECACA; color:#B91C1C; }
        .empty { padding:55px 20px; text-align:center; color:#64748B; }
        .empty strong { display:block; margin-bottom:10px; color:#101D3A; font-size:18px; }
        
        .pagination {
            padding: 16px 20px;
            border-top: 1px solid #E2E8F0;
            font-size: 13px;
        }

        .pagination svg {
            width: 16px !important;
            height: 16px !important;
            max-width: 16px !important;
            max-height: 16px !important;
            display: inline-block;
            vertical-align: middle;
        }

        .pagination a,
        .pagination span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 32px;
            min-height: 32px;
            padding: 6px 10px;
            font-size: 13px;
        }

        @media(max-width:750px) {
            header { padding:16px 5%; }
            .brand { font-size:16px; }
            .header-actions { gap:10px; }
            .header-actions a { font-size:12px; }
            main { margin-top:25px; padding:0 14px; }
            .page-heading { align-items:flex-start; flex-direction:column; }
            h1 { font-size:23px; }
            .filters { grid-template-columns:1fr; padding:15px; }
        }
    </style>
</head>
<body>
    @include('admin.partials.navigation')
<main>
        <div class="page-heading">
            <div>
                <h1>Gestion des catégories</h1>
                <p class="subtitle">Organisez les catégories parentes et les sous-catégories de votre catalogue.</p>
            </div>
            <a href="{{ route('admin.categories.create') }}" class="button">+ Ajouter une catégorie</a>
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

        <form method="GET" action="{{ route('admin.categories.index') }}" class="filters">
            <input type="search" name="search" value="{{ request('search') }}" placeholder="Rechercher une catégorie...">
            <select name="type">
                <option value="">Tous les types</option>
                <option value="parent" @selected(request('type') === 'parent')>Catégories parentes</option>
                <option value="child" @selected(request('type') === 'child')>Sous-catégories</option>
            </select>
            <select name="status">
                <option value="">Tous les statuts</option>
                <option value="1" @selected(request('status') === '1')>Actives</option>
                <option value="0" @selected(request('status') === '0')>Inactives</option>
            </select>
            <button type="submit" class="button">Filtrer</button>
        </form>

        <div class="table-container">
            @if ($categories->isNotEmpty())
                <table>
                    <thead>
                        <tr>
                            <th>Catégorie</th>
                            <th>Type</th>
                            <th>Catégorie parente</th>
                            <th>Produits</th>
                            <th>Sous-catégories</th>
                            <th>Ordre</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($categories as $category)
                            <tr>
                                <td>
                                    <div class="category-cell">
                                        <div class="category-image">
                                            @if ($category->image)
                                                <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}">
                                            @else
                                                {{ strtoupper(substr($category->name, 0, 1)) }}
                                            @endif
                                        </div>
                                        <div>
                                            <div class="category-name">{{ $category->name }}</div>
                                            <div class="slug">{{ $category->slug }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if ($category->parent_id)
                                        <span class="type type-child">Sous-catégorie</span>
                                    @else
                                        <span class="type">Parente</span>
                                    @endif
                                </td>
                                <td>{{ $category->parent?->name ?? '—' }}</td>
                                <td class="count">{{ $category->products_count }}</td>
                                <td>{{ $category->children_count }}</td>
                                <td>{{ $category->sort_order }}</td>
                                <td>
                                    @if ($category->is_active)
                                        <span class="status status-active">Active</span>
                                    @else
                                        <span class="status status-inactive">Inactive</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="actions">
                                        <a href="{{ route('admin.categories.edit', $category) }}" class="edit-link">Modifier</a>
                                        <form method="POST" action="{{ route('admin.categories.toggle', $category) }}" onsubmit="return confirm('Confirmer le changement de statut ?');">
                                            @csrf
                                            <button type="submit" class="toggle-button">{{ $category->is_active ? 'Désactiver' : 'Activer' }}</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Confirmer la suppression de cette catégorie ? La suppression sera refusée si elle contient des produits ou des sous-catégories.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="delete-button">Supprimer</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="pagination">{{ $categories->links() }}</div>
            @else
                <div class="empty">
                    <strong>Aucune catégorie trouvée</strong>
                    Aucun résultat ne correspond à vos critères.
                </div>
            @endif
        </div>
    </main>
</body>
</html>
