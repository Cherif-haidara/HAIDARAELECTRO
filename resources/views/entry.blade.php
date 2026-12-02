<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>HAIDARAELECTRO — Accès plateforme</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0; min-height: 100vh; display: grid;
            place-items: center; padding: 24px;
            background: #101D3A; font-family: Arial, sans-serif;
        }
        main {
            width: 100%; max-width: 900px; padding: 45px;
            background: white; border-radius: 20px;
        }
        h1 { color: #101D3A; }
        .brand { font-size: 30px; font-weight: 900; color: #101D3A; }
        .brand span { color: #2563EB; }
        .intro { color: #64748B; line-height: 1.6; margin-bottom: 30px; }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        article {
            padding: 25px; border: 1px solid #E2E8F0;
            border-radius: 14px; background: #F8FAFC;
        }
        article h2 { color: #101D3A; }
        article p { color: #64748B; line-height: 1.6; min-height: 48px; }
        a {
            display: block; padding: 14px; margin-top: 18px;
            border-radius: 8px; background: #2563EB;
            color: white; text-align: center; text-decoration: none;
            font-weight: bold;
        }
        a.secondary { background: transparent; color: #2563EB; }
        footer { margin-top: 30px; text-align: center; color: #94A3B8; font-size: 12px; }
        @media(max-width:600px) {
            main { padding: 25px; }
            .grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
<main>
    <div class="brand">HAIDARA<span>ELECTRO</span></div>
    <h1>Bienvenue sur notre plateforme</h1>
    <p class="intro">Choisissez votre espace pour accéder à HAIDARAELECTRO.</p>

    <div class="grid">
        <article>
            <h2>Espace client</h2>
            <p>Connectez-vous ou créez votre compte pour accéder à vos services.</p>
            <a href="{{ route('store.login') }}">Connexion client</a>
            <a class="secondary" href="{{ route('store.register') }}">Créer un compte</a>
        </article>
        <article>
            <h2>Espace administration</h2>
            <p>Accédez à l'espace sécurisé de gestion de la plateforme.</p>
            <a href="{{ route('admin.login') }}">Connexion administrateur</a>
        </article>
    </div>
    <footer>HAIDARAELECTRO · Accès sécurisé à la plateforme</footer>
</main>
</body>
</html>
