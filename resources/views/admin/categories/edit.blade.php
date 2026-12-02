<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier une catégorie | HAIDARAELECTRO</title>
    <style>
        * { box-sizing:border-box; }
        body { margin:0; background:#F1F5F9; color:#1E293B; font-family:Arial,sans-serif; }
        header { display:flex; justify-content:space-between; align-items:center; padding:18px 5%; background:#101D3A; color:white; }
        .brand { font-size:20px; font-weight:900; text-decoration:none; color:white; }
        .brand span { color:#60A5FA; }
        .header-actions { display:flex; align-items:center; gap:18px; }
        .header-actions a { color:#DBEAFE; text-decoration:none; font-size:14px; }
        header button { padding:10px 15px; border:1px solid #64748B; border-radius:8px; background:transparent; color:white; cursor:pointer; }
        main { max-width:1000px; margin:35px auto; padding:0 24px; }
        .page-heading { margin-bottom:25px; }
        h1 { margin:0 0 8px; color:#101D3A; font-size:28px; }
        .subtitle { margin:0; color:#64748B; font-size:14px; }
        .form-card { padding:30px; border:1px solid #E2E8F0; border-radius:14px; background:white; }
        .form-grid { display:grid; grid-template-columns:1fr 1fr; gap:22px; }
        .field { margin-bottom:22px; }
        .field.full { grid-column:1 / -1; }
        label { display:block; margin-bottom:9px; color:#334155; font-size:13px; font-weight:700; }
        .required { color:#DC2626; }
        input,textarea,select { width:100%; padding:13px; border:1px solid #CBD5E1; border-radius:8px; background:white; color:#1E293B; font-family:Arial,sans-serif; font-size:14px; }
        textarea { min-height:120px; resize:vertical; }
        input:focus,textarea:focus,select:focus { outline:2px solid #BFDBFE; border-color:#2563EB; }
        .help { margin-top:7px; color:#94A3B8; font-size:12px; }
        .checkbox-field { display:flex; align-items:center; gap:10px; padding:15px; border:1px solid #E2E8F0; border-radius:9px; background:#F8FAFC; }
        .checkbox-field input { width:18px; height:18px; accent-color:#2563EB; }
        .checkbox-field label { margin:0; cursor:pointer; }
        .errors { padding:14px 18px; margin-bottom:22px; border-radius:9px; background:#FEE2E2; color:#991B1B; font-size:13px; }
        .form-actions { display:flex; justify-content:flex-end; align-items:center; gap:12px; padding-top:24px; margin-top:8px; border-top:1px solid #E2E8F0; }
        .button { display:inline-block; padding:12px 19px; border:0; border-radius:9px; background:#2563EB; color:white; font-size:14px; font-weight:700; text-decoration:none; cursor:pointer; }
        .button:hover { background:#1D4ED8; }
        .button-secondary { background:#E2E8F0; color:#334155; }
        .button-secondary:hover { background:#CBD5E1; }
        @media(max-width:650px) {
            header { padding:16px 5%; }
            .brand { font-size:16px; }
            .header-actions { gap:10px; }
            .header-actions a { font-size:12px; }
            main { margin-top:25px; padding:0 14px; }
            h1 { font-size:23px; }
            .form-card { padding:20px 16px; }
            .form-grid { grid-template-columns:1fr; gap:0; }
            .field.full { grid-column:auto; }
            .form-actions { flex-direction:column-reverse; }
            .form-actions .button { width:100%; text-align:center; }
        }
    </style>
</head>
<body>
    @include('admin.partials.navigation')
<main>
        <div class="page-heading">
            <h1>Modifier une catégorie</h1>
            <p class="subtitle">Modifiez les informations de la catégorie {{ $category->name }}.</p>
        </div>

        @if ($errors->any())
            <div class="errors">
                <strong>Veuillez corriger les erreurs suivantes :</strong>
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="form-card">
            <form method="POST" action="{{ route('admin.categories.update', $category) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="form-grid">
                    <div class="field full">
                        <label for="name">Nom de la catégorie <span class="required">*</span></label>
                        <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}" maxlength="150" required autofocus>
                    </div>

                    <div class="field full">
                        <label for="parent_id">Catégorie parente</label>
                        <select id="parent_id" name="parent_id">
                            <option value="">Aucune — catégorie principale</option>
                            @foreach ($parents as $parent)
                                <option value="{{ $parent->id }}" @selected(old('parent_id', $category->parent_id) == $parent->id)>{{ $parent->name }}</option>
                            @endforeach
                        </select>
                        <p class="help">Une catégorie qui possède déjà des sous-catégories ne peut pas devenir une sous-catégorie.</p>
                    </div>

                    <div class="field full">
                        <label for="description">Description</label>
                        <textarea id="description" name="description">{{ old('description', $category->description) }}</textarea>
                    </div>

                    <div class="field full">
                        <label for="image">Image de la catégorie</label>
                        @if ($category->image)
                            <div style="margin-bottom:15px;">
                                <p style="font-size:13px;font-weight:700;margin-bottom:8px;">Image actuellement enregistrée</p>
                                <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}" style="max-width:220px;max-height:160px;object-fit:contain;border:1px solid #E2E8F0;border-radius:10px;padding:8px;background:#F8FAFC;">
                            </div>
                        @else
                            <p class="help">Aucune image enregistrée pour cette catégorie.</p>
                        @endif
                        <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp">
                        <p class="help">Formats JPG, PNG ou WebP. Taille maximale : 2 Mo. Laissez vide pour conserver l'image actuelle.</p>
                        <div id="image-preview-container" style="display:none;margin-top:15px;">
                            <p style="font-size:13px;font-weight:700;margin-bottom:8px;">Aperçu de la nouvelle image</p>
                            <img id="image-preview" src="" alt="Aperçu" style="max-width:220px;max-height:160px;object-fit:contain;border:1px solid #E2E8F0;border-radius:10px;padding:8px;background:#F8FAFC;">
                        </div>
                    </div>

                    <div class="field">
                        <label for="sort_order">Ordre d'affichage</label>
                        <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $category->sort_order) }}" min="0" required>
                    </div>

                    <div class="field">
                        <label>Visibilité</label>
                        <div class="checkbox-field">
                            <input type="checkbox" id="is_active" name="is_active" value="1" @checked(old('is_active', $category->is_active))>
                            <label for="is_active">Catégorie active</label>
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <a href="{{ route('admin.categories.index') }}" class="button button-secondary">Annuler</a>
                    <button type="submit" class="button">Enregistrer les modifications</button>
                </div>
            </form>
        </div>
    </main>
    <script>
    document.getElementById('image').addEventListener('change', function(event) {
        const file = event.target.files[0];
        const container = document.getElementById('image-preview-container');
        const preview = document.getElementById('image-preview');
        if (!file) { container.style.display = 'none'; preview.src = ''; return; }
        if (!['image/jpeg','image/png','image/webp'].includes(file.type)) {
            alert('Format non autorisé. Choisissez JPG, PNG ou WebP.');
            event.target.value = ''; container.style.display = 'none'; return;
        }
        if (file.size > 2 * 1024 * 1024) {
            alert('Image trop volumineuse. La taille maximale est de 2 Mo.');
            event.target.value = ''; container.style.display = 'none'; return;
        }
        preview.src = URL.createObjectURL(file);
        container.style.display = 'block';
    });
    </script>
</body>
</html>
