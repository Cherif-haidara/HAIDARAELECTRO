<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier une marque | HAIDARAELECTRO</title>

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
            max-width: 1000px;
            margin: 35px auto;
            padding: 0 24px;
        }

        .page-heading { margin-bottom: 25px; }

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

        .form-card {
            padding: 30px;
            border: 1px solid #E2E8F0;
            border-radius: 14px;
            background: white;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 22px;
        }

        .field { margin-bottom: 22px; }
        .field.full { grid-column: 1 / -1; }

        label {
            display: block;
            margin-bottom: 9px;
            color: #334155;
            font-size: 13px;
            font-weight: 700;
        }

        .required { color: #DC2626; }

        input, textarea {
            width: 100%;
            padding: 13px;
            border: 1px solid #CBD5E1;
            border-radius: 8px;
            background: white;
            color: #1E293B;
            font-family: Arial, sans-serif;
            font-size: 14px;
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        input:focus, textarea:focus {
            outline: 2px solid #BFDBFE;
            border-color: #2563EB;
        }

        .help {
            margin-top: 7px;
            color: #94A3B8;
            font-size: 12px;
        }

        .checkbox-field {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 15px;
            border: 1px solid #E2E8F0;
            border-radius: 9px;
            background: #F8FAFC;
        }

        .checkbox-field input {
            width: 18px;
            height: 18px;
            accent-color: #2563EB;
        }

        .checkbox-field label {
            margin: 0;
            cursor: pointer;
        }

        .errors {
            padding: 14px 18px;
            margin-bottom: 22px;
            border-radius: 9px;
            background: #FEE2E2;
            color: #991B1B;
            font-size: 13px;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 12px;
            padding-top: 24px;
            margin-top: 8px;
            border-top: 1px solid #E2E8F0;
        }

        .button {
            display: inline-block;
            padding: 12px 19px;
            border: 0;
            border-radius: 9px;
            background: #2563EB;
            color: white;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
        }

        .button:hover { background: #1D4ED8; }

        .button-secondary {
            background: #E2E8F0;
            color: #334155;
        }

        .button-secondary:hover { background: #CBD5E1; }

        @media (max-width: 650px) {
            header { padding: 16px 5%; }
            .brand { font-size: 16px; }
            .header-actions { gap: 10px; }
            .header-actions a { font-size: 12px; }
            main { margin-top: 25px; padding: 0 14px; }
            h1 { font-size: 23px; }
            .form-card { padding: 20px 16px; }
            .form-grid { grid-template-columns: 1fr; gap: 0; }
            .field.full { grid-column: auto; }
            .form-actions { flex-direction: column-reverse; }
            .form-actions .button {
                width: 100%;
                text-align: center;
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
            <h1>Modifier une marque</h1>
            <p class="subtitle">
                Modifiez les informations de la marque {{ $brand->name }}.
            </p>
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
            <form method="POST" action="{{ route('admin.brands.update', $brand) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="form-grid">
                    <div class="field full">
                        <label for="name">
                            Nom de la marque <span class="required">*</span>
                        </label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name', $brand->name) }}"
                            maxlength="150"
                            required
                            autofocus
                        >
                    </div>

                    <div class="field full">
                        <label for="description">Description</label>

                        <textarea
                            id="description"
                            name="description"
                        >{{ old('description', $brand->description) }}</textarea>
                    </div>

                    <div class="field full">
                        <label for="logo">Logo de la marque</label>

                        @if ($brand->logo)
                            <div style="margin-bottom:15px;">
                                <p style="font-size:13px;font-weight:700;margin-bottom:8px;">
                                    Logo actuellement enregistré
                                </p>
                                <img
                                    src="{{ asset('storage/' . $brand->logo) }}"
                                    alt="Logo actuel de {{ $brand->name }}"
                                    style="max-width:180px;max-height:150px;object-fit:contain;border:1px solid #E2E8F0;border-radius:10px;padding:8px;background:#F8FAFC;"
                                >
                            </div>
                        @else
                            <p class="help">Aucun logo enregistré pour cette marque.</p>
                        @endif

                        <input
                            type="file"
                            id="logo"
                            name="logo"
                            accept="image/jpeg,image/png,image/webp"
                        >

                        <p class="help">
                            Choisissez une nouvelle image JPG, PNG ou WebP. Taille maximale : 2 Mo.
                            Laissez ce champ vide pour conserver le logo actuel.
                        </p>

                        <div id="logo-preview-container" style="display:none;margin-top:15px;">
                            <p style="font-size:13px;font-weight:700;margin-bottom:8px;">
                                Aperçu du nouveau logo
                            </p>
                            <img
                                id="logo-preview"
                                src=""
                                alt="Aperçu du nouveau logo"
                                style="max-width:180px;max-height:150px;object-fit:contain;border:1px solid #E2E8F0;border-radius:10px;padding:8px;background:#F8FAFC;"
                            >
                        </div>
                    </div>

                    <div class="field">
                        <label for="sort_order">Ordre d'affichage</label>

                        <input
                            type="number"
                            id="sort_order"
                            name="sort_order"
                            value="{{ old('sort_order', $brand->sort_order) }}"
                            min="0"
                            required
                        >
                    </div>

                    <div class="field">
                        <label>Visibilité de la marque</label>

                        <div class="checkbox-field">
                            <input
                                type="checkbox"
                                id="is_active"
                                name="is_active"
                                value="1"
                                @checked(old('is_active', $brand->is_active))
                            >

                            <label for="is_active">Marque active</label>
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <a
                        href="{{ route('admin.brands.index') }}"
                        class="button button-secondary"
                    >
                        Annuler
                    </a>

                    <button type="submit" class="button">
                        Enregistrer les modifications
                    </button>
                </div>
            </form>
        </div>
    </main>

<script>
document.getElementById('logo').addEventListener('change', function (event) {
    const file = event.target.files[0];
    const container = document.getElementById('logo-preview-container');
    const preview = document.getElementById('logo-preview');

    if (!file) {
        container.style.display = 'none';
        preview.src = '';
        return;
    }

    const allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];

    if (!allowedTypes.includes(file.type)) {
        alert('Format non autorisé. Choisissez JPG, PNG ou WebP.');
        event.target.value = '';
        container.style.display = 'none';
        preview.src = '';
        return;
    }

    if (file.size > 2 * 1024 * 1024) {
        alert('Image trop volumineuse. La taille maximale est de 2 Mo.');
        event.target.value = '';
        container.style.display = 'none';
        preview.src = '';
        return;
    }

    preview.src = URL.createObjectURL(file);
    container.style.display = 'block';
});
</script>
\n</body>
</html>
