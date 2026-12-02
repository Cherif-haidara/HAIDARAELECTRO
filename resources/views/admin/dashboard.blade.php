<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration | HAIDARAELECTRO</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; background: #F1F5F9; color: #1E293B; font-family: Arial, sans-serif; }
        header {
            display: flex; justify-content: space-between; align-items: center;
            padding: 20px 5%; background: #101D3A; color: white;
        }
        .brand { font-size: 20px; font-weight: 900; }
        .brand span { color: #60A5FA; }
        header form { margin: 0; }
        header button {
            padding: 10px 16px; border: 1px solid #64748B;
            border-radius: 8px; background: transparent; color: white; cursor: pointer;
        }
        main { max-width: 1200px; margin: 45px auto; padding: 0 24px; }
        h1 { margin-bottom: 8px; color: #101D3A; }
        .intro { color: #64748B; }
        .stats {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
            gap: 20px; margin-top: 32px;
        }
        .stat { padding: 25px; border: 1px solid #E2E8F0; border-radius: 15px; background: white; }
        .stat p { margin: 0 0 14px; color: #64748B; font-size: 13px; }
        .stat strong { color: #2563EB; font-size: 30px; }
        .notice { margin-top: 30px; padding: 20px; border-radius: 12px; background: #DBEAFE; color: #1E40AF; }
    </style>
</head>
<body>
    @include('admin.partials.navigation')
    <header>
        <div class="brand">HAIDARA<span>ELECTRO</span></div>
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit">Déconnexion</button>
        </form>
    </header>

    <main>
        <h1>Tableau de bord</h1>
        <p class="intro">Bienvenue dans votre espace d'administration.</p>

        <div class="stats">
            <div class="stat"><p>Total des produits</p><strong>{{ $stats['products'] }}</strong></div>
            <div class="stat"><p>Produits publiés</p><strong>{{ $stats['published_products'] }}</strong></div>
            <div class="stat"><p>Catégories</p><strong>{{ $stats['categories'] }}</strong></div>
            <div class="stat"><p>Marques</p><strong>{{ $stats['brands'] }}</strong></div>
            <div class="stat"><p>Entrepôts</p><strong>{{ $stats['warehouses'] }}</strong></div>
        </div>

        <div class="notice">
            L'espace d'administration est sécurisé. La gestion détaillée du catalogue sera ajoutée dans les prochaines étapes.
        </div>
    </main>
</body>
</html>
