<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un produit - HAIDARAELECTRO</title>

    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 35px 20px;
            background: #F1F5F9;
            color: #1E293B;
            font-family: Arial, sans-serif;
        }
        .container { max-width: 1000px; margin: auto; }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }
        .brand { color: #101D3A; font-size: 22px; font-weight: 800; }
        a { text-decoration: none; }
        .back { color: #2563EB; font-weight: 600; }
        .panel {
            background: white;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 5px 25px rgba(15, 23, 42, .06);
        }
        h1 { margin: 0 0 8px; color: #101D3A; font-size: 26px; }
        .subtitle { margin-bottom: 28px; color: #64748B; }
        .section-title {
            margin: 28px 0 18px;
            padding-bottom: 10px;
            border-bottom: 1px solid #E2E8F0;
            color: #101D3A;
            font-size: 17px;
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }
        .field { display: flex; flex-direction: column; gap: 8px; }
        .full { grid-column: 1 / -1; }
        label { font-size: 14px; font-weight: 600; }
        input, select, textarea {
            width: 100%;
            padding: 12px 13px;
            border: 1px solid #CBD5E1;
            border-radius: 8px;
            background: white;
            color: #1E293B;
            font: inherit;
            outline: none;
        }
        input:focus, select:focus, textarea:focus {
            border-color: #2563EB;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .12);
        }
        textarea { min-height: 110px; resize: vertical; }
        .error { color: #DC2626; font-size: 13px; }
        .checkbox {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 8px;
        }
        .checkbox input { width: 18px; height: 18px; }
        .checkbox label { font-weight: 500; }
        .actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 30px;
        }
        .btn {
            display: inline-block;
            padding: 12px 20px;
            border: 0;
            border-radius: 8px;
            font-weight: 700;
            cursor: pointer;
            font-size: 14px;
        }
        .btn-primary { background: #2563EB; color: white; }
        .btn-secondary { background: #E2E8F0; color: #334155; }
        .alert {
            padding: 14px;
            margin-bottom: 20px;
            border-radius: 8px;
            background: #FEF2F2;
            color: #B91C1C;
        }
        @media (max-width: 650px) {
            body { padding: 18px 12px; }
            .panel { padding: 20px 15px; }
            .grid { grid-template-columns: 1fr; }
            .full { grid-column: auto; }
            .header { align-items: flex-start; flex-direction: column; }
            .actions { flex-direction: column; }
            .btn { text-align: center; }
        }
    </style>
</head>

<body>
    @include('admin.partials.navigation')
<div class="container">
    <div class="header">
        <div class="brand">HAIDARAELECTRO</div>
        <a class="back" href="{{ route('admin.products.index') }}">
            ← Retour au catalogue
        </a>
    </div>

    <div class="panel">
        <h1>Modifier un produit</h1>
        <p class="subtitle">
            Modifiez les informations de {{ $product->name }}.
        </p>

        @if ($errors->any())
            <div class="alert">
                <strong>Veuillez corriger les erreurs suivantes :</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <h2 class="section-title">Informations générales</h2>

            <div class="grid">
                <div class="field">
                    <label for="name">Nom du produit *</label>
                    <input id="name" name="name" type="text"
                           value="{{ old('name', $product->name) }}"
                           maxlength="200" required>
                    @error('name') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="field">
                    <label for="sku">Référence SKU *</label>
                    <input id="sku" name="sku" type="text"
                           value="{{ old('sku', $product->sku) }}"
                           maxlength="100" required>
                    @error('sku') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="field">
                    <label for="category_id">Catégorie *</label>
                    <select id="category_id" name="category_id" required>
                        <option value="">Sélectionner une catégorie</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                @selected(old('category_id', $product->category_id) == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="field">
                    <label for="brand_id">Marque</label>
                    <select id="brand_id" name="brand_id">
                        <option value="">Sans marque</option>
                        @foreach ($brands as $brand)
                            <option value="{{ $brand->id }}"
                                @selected(old('brand_id', $product->brand_id) == $brand->id)>
                                {{ $brand->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('brand_id') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="field full">
                    <label for="short_description">Description courte</label>
                    <input id="short_description" name="short_description"
                           type="text" maxlength="500"
                           value="{{ old('short_description', $product->short_description) }}">
                    @error('short_description') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="field full">
                    <label for="description">Description détaillée</label>
                    <textarea id="description" name="description">{{ old('description', $product->description) }}</textarea>
                    @error('description') <span class="error">{{ $message }}</span> @enderror
                </div>
            </div>

            <h2 class="section-title">Photos du produit</h2>

            @if ($product->images->isNotEmpty())
                <div class="grid">
                    @foreach ($product->images->sortBy('sort_order') as $image)
                        <div class="field" style="padding:14px;border:1px solid #E2E8F0;border-radius:12px;background:#F8FAFC">
                            <img src="{{ asset('storage/' . $image->image_path) }}"
                                 alt="{{ $image->alt_text ?? $product->name }}"
                                 style="width:100%;height:160px;object-fit:contain;border:1px solid #E2E8F0;border-radius:10px;background:#fff;padding:8px">

                            @if ($image->is_primary)
                                <strong style="color:#2563EB">★ Photo principale</strong>
                            @else
                                <button class="btn btn-secondary" type="submit"
                                        form="primary-image-{{ $image->id }}">
                                    Définir comme principale
                                </button>
                            @endif

                            <button class="btn btn-secondary" type="submit"
                                    form="delete-image-{{ $image->id }}"
                                    style="background:#FEE2E2;color:#B91C1C">
                                Supprimer cette photo
                            </button>
                        </div>
                    @endforeach
                </div>
            @else
                <p>Aucune photo enregistrée pour ce produit.</p>
            @endif

            <div class="grid">
                <div class="field full">
                    <label for="images">Ajouter de nouvelles photos (8 maximum par envoi)</label>
                    <input id="images" name="images[]" type="file"
                           accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                           multiple>
                    <small>Formats JPG, JPEG, PNG et WebP. 5 Mo maximum par photo. Les photos existantes seront conservées.</small>
                    @error('images') <span class="error">{{ $message }}</span> @enderror
                    @error('images.*') <span class="error">{{ $message }}</span> @enderror
                </div>
            </div>

            <h2 class="section-title">Prix et caractéristiques</h2>

            <div class="grid">
                <div class="field">
                    <label for="purchase_price">Prix d'achat (GNF)</label>
                    <input id="purchase_price" name="purchase_price"
                           type="number" min="0" step="1"
                           value="{{ old('purchase_price', $product->purchase_price) }}">
                    @error('purchase_price') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="field">
                    <label for="selling_price">Prix de vente (GNF) *</label>
                    <input id="selling_price" name="selling_price"
                           type="number" min="0" step="1"
                           value="{{ old('selling_price', $product->selling_price) }}"
                           required>
                    @error('selling_price') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="field">
                    <label for="weight">Poids (kg)</label>
                    <input id="weight" name="weight" type="number"
                           min="0" step="0.001"
                           value="{{ old('weight', $product->weight) }}">
                    @error('weight') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="field">
                    <label for="status">Statut *</label>
                    <select id="status" name="status" required>
                        <option value="draft" @selected(old('status', $product->status) === 'draft')>
                            Brouillon
                        </option>
                        <option value="published" @selected(old('status', $product->status) === 'published')>
                            Publié
                        </option>
                        <option value="archived" @selected(old('status', $product->status) === 'archived')>
                            Archivé
                        </option>
                    </select>
                    @error('status') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="field full">
                    <div class="checkbox">
                        <input id="is_featured" name="is_featured"
                               type="checkbox" value="1"
                               @checked(old('is_featured', $product->is_featured))>
                        <label for="is_featured">Mettre ce produit en vedette</label>
                    </div>
                </div>
            </div>

            <h2 class="section-title">Promotion commerciale</h2>

            @php
                $promotion = $product->promotion;
            @endphp

            <div class="grid">
                <div class="field full">
                    <div class="checkbox">
                        <input id="promotion_enabled" name="promotion_enabled"
                               type="checkbox" value="1"
                               @checked(old('promotion_enabled', $promotion?->is_active ?? false))>
                        <label for="promotion_enabled">Activer une promotion sur ce produit</label>
                    </div>
                    <small>Décochez cette case pour désactiver la promotion sans effacer ses paramètres.</small>
                </div>

                <div class="field">
                    <label for="discount_type">Type de réduction</label>
                    <select id="discount_type" name="discount_type">
                        <option value="percentage"
                            @selected(old('discount_type', $promotion?->discount_type ?? 'percentage') === 'percentage')>
                            Pourcentage (%)
                        </option>
                        <option value="fixed_amount"
                            @selected(old('discount_type', $promotion?->discount_type) === 'fixed_amount')>
                            Montant fixe (GNF)
                        </option>
                    </select>
                    @error('discount_type') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="field">
                    <label for="discount_value">Valeur de la réduction</label>
                    <input id="discount_value" name="discount_value"
                           type="number" min="1" step="1"
                           value="{{ old('discount_value', $promotion?->discount_value) }}">
                    @error('discount_value') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="field">
                    <label for="starts_at">Début de la promotion</label>
                    <input id="starts_at" name="starts_at" type="datetime-local"
                           value="{{ old('starts_at', $promotion?->starts_at?->format('Y-m-d\TH:i')) }}">
                    @error('starts_at') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="field">
                    <label for="ends_at">Fin de la promotion</label>
                    <input id="ends_at" name="ends_at" type="datetime-local"
                           value="{{ old('ends_at', $promotion?->ends_at?->format('Y-m-d\TH:i')) }}">
                    @error('ends_at') <span class="error">{{ $message }}</span> @enderror
                </div>
            </div>

            <h2 class="section-title">Référencement (SEO)</h2>

            <div class="grid">
                <div class="field full">
                    <label for="meta_title">Titre SEO</label>
                    <input id="meta_title" name="meta_title"
                           type="text" maxlength="255"
                           value="{{ old('meta_title', $product->meta_title) }}">
                    @error('meta_title') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="field full">
                    <label for="meta_description">Description SEO</label>
                    <textarea id="meta_description" name="meta_description"
                              maxlength="500">{{ old('meta_description', $product->meta_description) }}</textarea>
                    @error('meta_description') <span class="error">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="actions">
                <a class="btn btn-secondary"
                   href="{{ route('admin.products.index') }}">Annuler</a>
                <button class="btn btn-primary" type="submit">
                    Enregistrer les modifications
                </button>
            </div>
        </form>

        @foreach ($product->images as $image)
            @if (!$image->is_primary)
                <form id="primary-image-{{ $image->id }}" method="POST"
                      action="{{ route('admin.products.images.primary', [$product, $image]) }}">
                    @csrf
                </form>
            @endif

            <form id="delete-image-{{ $image->id }}" method="POST"
                  action="{{ route('admin.products.images.destroy', [$product, $image]) }}"
                  onsubmit="return confirm('Voulez-vous vraiment supprimer cette photo ?');">
                @csrf
                @method('DELETE')
            </form>
        @endforeach
    </div>
</div>
</body>
</html>
