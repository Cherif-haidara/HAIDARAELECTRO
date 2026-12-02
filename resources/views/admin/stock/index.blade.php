<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion du stock | HAIDARAELECTRO</title>

    <style>
        * { box-sizing:border-box; }
        body { margin:0; background:#F1F5F9; color:#1E293B; font-family:Arial,sans-serif; }
        main { max-width:1500px; margin:35px auto; padding:0 24px; }
        h1 { margin:0 0 8px; color:#101D3A; font-size:28px; }
        .subtitle { margin:0; color:#64748B; font-size:14px; }
        .heading { display:flex; justify-content:space-between; align-items:center; gap:20px; margin-bottom:25px; }
        .button { display:inline-block; padding:11px 16px; border:0; border-radius:8px; background:#2563EB; color:white; font-weight:700; text-decoration:none; cursor:pointer; font-size:13px; }
        .button:hover { background:#1D4ED8; }
        .button-secondary { background:#101D3A; }
        .stats { display:grid; grid-template-columns:repeat(4,1fr); gap:16px; margin-bottom:22px; }
        .stat { padding:21px; border:1px solid #E2E8F0; border-radius:13px; background:white; }
        .stat-label { color:#64748B; font-size:12px; font-weight:700; }
        .stat-value { margin-top:10px; color:#101D3A; font-size:27px; font-weight:800; }
        .warehouse { margin-bottom:20px; padding:14px 18px; border:1px solid #BFDBFE; border-radius:10px; background:#EFF6FF; color:#1E40AF; font-size:13px; }
        .alert,.errors { padding:14px 18px; margin-bottom:20px; border-radius:9px; font-size:13px; }
        .alert { background:#DCFCE7; color:#166534; }
        .errors { background:#FEE2E2; color:#991B1B; }
        .toolbar { display:flex; justify-content:space-between; align-items:center; gap:15px; margin-bottom:16px; }
        .search { display:flex; gap:10px; width:min(100%,550px); }
        input,select,textarea { width:100%; min-width:0; padding:11px 12px; border:1px solid #CBD5E1; border-radius:8px; background:white; color:#1E293B; font-size:13px; }
        input:focus,select:focus,textarea:focus { outline:2px solid #BFDBFE; border-color:#2563EB; }
        .table-container { overflow-x:auto; border:1px solid #E2E8F0; border-radius:13px; background:white; }
        table { width:100%; min-width:850px; border-collapse:collapse; }
        th,td { padding:15px; border-bottom:1px solid #E2E8F0; text-align:left; font-size:13px; }
        th { background:#F8FAFC; color:#64748B; font-size:11px; text-transform:uppercase; letter-spacing:.4px; }
        tbody tr:last-child td { border-bottom:0; }
        .product-name { color:#101D3A; font-weight:700; }
        .sku { margin-top:5px; color:#94A3B8; font-size:11px; }
        .quantity { font-weight:800; color:#101D3A; }
        .available { color:#15803D; font-weight:800; }
        .reserved { color:#D97706; font-weight:700; }
        .untracked { display:inline-block; padding:6px 9px; border-radius:20px; background:#FEF3C7; color:#92400E; font-size:11px; font-weight:700; }
        .status-ok { display:inline-block; padding:6px 9px; border-radius:20px; background:#DCFCE7; color:#166534; font-size:11px; font-weight:700; }
        .status-empty { display:inline-block; padding:6px 9px; border-radius:20px; background:#FEE2E2; color:#991B1B; font-size:11px; font-weight:700; }
        .pagination { padding:16px 20px; border-top:1px solid #E2E8F0; font-size:13px; }
        .pagination svg { width:16px!important; height:16px!important; }
        .pagination a,.pagination span { display:inline-flex; align-items:center; justify-content:center; min-width:32px; min-height:32px; padding:6px 10px; }
        .empty { padding:45px 20px; text-align:center; color:#64748B; }
        .modal { display:none; position:fixed; inset:0; z-index:1000; align-items:center; justify-content:center; padding:20px; background:rgba(15,23,42,.65); }
        .modal.open { display:flex; }
        .modal-content { width:100%; max-width:520px; max-height:90vh; overflow-y:auto; padding:25px; border-radius:15px; background:white; box-shadow:0 20px 60px #0003; }
        .modal h2 { margin:0 0 8px; color:#101D3A; font-size:21px; }
        .modal-description { margin:0 0 20px; color:#64748B; font-size:13px; }
        .field { margin-bottom:15px; }
        .field label { display:block; margin-bottom:7px; color:#334155; font-size:12px; font-weight:700; }
        .modal-actions { display:flex; justify-content:flex-end; gap:10px; margin-top:20px; }
        .cancel { padding:11px 15px; border:1px solid #CBD5E1; border-radius:8px; background:white; cursor:pointer; }
        @media(max-width:850px) {
            .stats { grid-template-columns:repeat(2,1fr); }
        }
        @media(max-width:600px) {
            main { margin-top:25px; padding:0 14px; }
            .heading,.toolbar { align-items:stretch; flex-direction:column; }
            h1 { font-size:23px; }
            .stats { gap:10px; }
            .stat { padding:15px; }
            .stat-value { font-size:23px; }
            .search { width:100%; }
        }
    </style>
</head>
<body>
    @include('admin.partials.navigation')

    <main>
        <div class="heading">
            <div>
                <h1>Gestion du stock</h1>
                <p class="subtitle">Suivez les quantités physiques, les réservations et les disponibilités.</p>
            </div>
            <a href="{{ route('admin.stock.movements') }}" class="button button-secondary">
                Historique des mouvements
            </a>
        </div>

        <div class="warehouse">
            <strong>Entrepôt :</strong> {{ $warehouse->name }}
            @if($warehouse->city)
                — {{ $warehouse->city }}
            @endif
        </div>

        @if(session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="errors">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="stats">
            <div class="stat">
                <div class="stat-label">PRODUITS AU CATALOGUE</div>
                <div class="stat-value">{{ number_format($stats['products'], 0, ',', ' ') }}</div>
            </div>
            <div class="stat">
                <div class="stat-label">PRODUITS SUIVIS EN STOCK</div>
                <div class="stat-value">{{ number_format($stats['tracked'], 0, ',', ' ') }}</div>
            </div>
            <div class="stat">
                <div class="stat-label">UNITÉS PHYSIQUES</div>
                <div class="stat-value">{{ number_format($stats['units'], 0, ',', ' ') }}</div>
            </div>
            <div class="stat">
                <div class="stat-label">MOUVEMENTS ENREGISTRÉS</div>
                <div class="stat-value">{{ number_format($stats['movements'], 0, ',', ' ') }}</div>
            </div>
        </div>

        <div class="toolbar">
            <form method="GET" action="{{ route('admin.stock.index') }}" class="search">
                <input type="search" name="search" value="{{ request('search') }}"
                       placeholder="Rechercher un produit ou une référence...">
                <button type="submit" class="button">Rechercher</button>
            </form>
            <span class="subtitle">{{ $products->total() }} produit(s)</span>
        </div>

        <div class="table-container">
            @if($products->isNotEmpty())
                <table>
                    <thead>
                        <tr>
                            <th>Produit</th>
                            <th>Stock physique</th>
                            <th>Réservé</th>
                            <th>Disponible</th>
                            <th>État</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                            @php
                                $inventory = $product->inventories->first();
                            @endphp
                            <tr>
                                <td>
                                    <div class="product-name">{{ $product->name }}</div>
                                    <div class="sku">Réf. : {{ $product->sku }}</div>
                                </td>

                                @if($inventory)
                                    <td class="quantity">{{ number_format($inventory->quantity_on_hand, 0, ',', ' ') }}</td>
                                    <td class="reserved">{{ number_format($inventory->quantity_reserved, 0, ',', ' ') }}</td>
                                    <td class="available">{{ number_format($inventory->available_quantity, 0, ',', ' ') }}</td>
                                    <td>
                                        @if($inventory->available_quantity > 0)
                                            <span class="status-ok">Disponible</span>
                                        @else
                                            <span class="status-empty">Épuisé</span>
                                        @endif
                                    </td>
                                @else
                                    <td colspan="3"><span class="untracked">Non initialisé</span></td>
                                    <td><span class="untracked">À initialiser</span></td>
                                @endif

                                <td>
                                    <button type="button" class="button movement-button"
                                            data-product-id="{{ $product->id }}"
                                            data-product-name="{{ $product->name }}">
                                        Mouvement
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="pagination">{{ $products->links() }}</div>
            @else
                <div class="empty">
                    <strong>Aucun produit trouvé</strong><br>
                    Modifiez votre recherche ou ajoutez des produits au catalogue.
                </div>
            @endif
        </div>
    </main>

    <div class="modal" id="movementModal">
        <div class="modal-content">
            <h2>Enregistrer un mouvement</h2>
            <p class="modal-description" id="selectedProduct"></p>

            <form method="POST" action="{{ route('admin.stock.movements.store') }}">
                @csrf

                <input type="hidden" name="product_id" id="movementProductId">

                <div class="field">
                    <label for="movementType">Type de mouvement</label>
                    <select name="type" id="movementType" required>
                        <option value="in">Entrée de stock</option>
                        <option value="out">Sortie de stock</option>
                        <option value="adjustment_in">Correction positive</option>
                        <option value="adjustment_out">Correction négative</option>
                    </select>
                </div>

                <div class="field">
                    <label for="movementQuantity">Quantité</label>
                    <input type="number" name="quantity" id="movementQuantity"
                           min="1" max="4294967295" required>
                </div>

                <div class="field">
                    <label for="movementCost">Coût unitaire (GNF, facultatif)</label>
                    <input type="number" name="unit_cost" id="movementCost" min="0">
                </div>

                <div class="field">
                    <label for="movementReference">Numéro de référence (facultatif)</label>
                    <input type="text" name="reference_number" id="movementReference"
                           maxlength="100" placeholder="Ex. : BON-ACHAT-001">
                </div>

                <div class="field">
                    <label for="movementNotes">Notes (facultatif)</label>
                    <textarea name="notes" id="movementNotes" rows="3"
                              maxlength="5000" placeholder="Informations complémentaires..."></textarea>
                </div>

                <div class="modal-actions">
                    <button type="button" class="cancel" id="closeMovement">Annuler</button>
                    <button type="submit" class="button">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const modal = document.getElementById('movementModal');

        document.querySelectorAll('.movement-button').forEach(button => {
            button.addEventListener('click', () => {
                document.getElementById('movementProductId').value = button.dataset.productId;
                document.getElementById('selectedProduct').textContent =
                    'Produit : ' + button.dataset.productName;
                document.getElementById('movementQuantity').value = '';
                document.getElementById('movementCost').value = '';
                document.getElementById('movementReference').value = '';
                document.getElementById('movementNotes').value = '';
                document.getElementById('movementType').value = 'in';
                modal.classList.add('open');
            });
        });

        document.getElementById('closeMovement').addEventListener('click', () => {
            modal.classList.remove('open');
        });

        modal.addEventListener('click', event => {
            if (event.target === modal) {
                modal.classList.remove('open');
            }
        });
    </script>
</body>
</html>
