<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion client | HAIDARAELECTRO</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 24px;
            background: #101D3A;
            font-family: Arial, sans-serif;
        }

        .login-card {
            width: 100%;
            max-width: 440px;
            padding: 42px;
            border-radius: 20px;
            background: white;
            box-shadow: 0 24px 70px rgba(0,0,0,.25);
        }

        .brand {
            color: #101D3A;
            font-size: 23px;
            font-weight: 900;
            text-align: center;
            width: 100%;
        }

        .brand span { color: #2563EB; }

        h1 {
            margin: 32px 0 8px;
            color: #101D3A;
            font-size: 25px;
        }

        .subtitle {
            margin: 0 0 25px;
            color: #64748B;
            font-size: 14px;
            line-height: 1.6;
        }

        label {
            display: block;
            margin: 18px 0 8px;
            color: #334155;
            font-size: 13px;
            font-weight: 700;
        }

        input[type=email],
        input[type=password] {
            width: 100%;
            padding: 14px;
            border: 1px solid #CBD5E1;
            border-radius: 9px;
            font-size: 14px;
        }

        input:focus {
            outline: 2px solid #2563EB;
            border-color: #2563EB;
        }

        .password-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin: 18px 0 23px;
            font-size: 12px;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 7px;
            color: #475569;
        }

        .remember input { margin: 0; }

        a {
            color: #2563EB;
            font-weight: 700;
            text-decoration: none;
        }

        a:hover { text-decoration: underline; }

        button {
            width: 100%;
            padding: 15px;
            border: 0;
            border-radius: 9px;
            background: #2563EB;
            color: white;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
        }

        button:hover { background: #1D4ED8; }

        .errors, .success {
            margin: 18px 0;
            padding: 12px 15px;
            border-radius: 9px;
            font-size: 13px;
        }

        .errors {
            background: #FEF2F2;
            color: #DC2626;
        }

        .success {
            background: #ECFDF5;
            color: #047857;
        }

        .errors p { margin: 5px 0; }

        .register-link {
            margin-top: 23px;
            text-align: center;
            color: #64748B;
            font-size: 13px;
        }

        .footer {
            margin-top: 25px;
            text-align: center;
            color: #94A3B8;
            font-size: 12px;
        }

        @media (max-width: 520px) {
            body { padding: 16px; }
            .login-card { padding: 30px 23px; }
            .password-options { flex-wrap: wrap; }
        }
    </style>
</head>

<body>
    <main class="login-card">
        <div class="brand">HAIDARA<span>ELECTRO</span></div>

        <h1>Espace client</h1>
        <p class="subtitle">
            Connectez-vous pour accéder à votre compte
            et suivre vos commandes.
        </p>

        @if (session('success'))
            <div class="success" role="status">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="errors" role="alert">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('store.login.submit') }}">
            @csrf

            <label for="email">Adresse e-mail</label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                autocomplete="username"
                placeholder="exemple@email.com"
                required
                autofocus
            >

            <label for="password">Mot de passe</label>
            <input
                id="password"
                type="password"
                name="password"
                autocomplete="current-password"
                placeholder="Votre mot de passe"
                required
            >

            <div class="password-options">
                <label class="remember">
                    <input type="checkbox" name="remember" value="1">
                    Se souvenir de moi
                </label>

                <a href="{{ route('store.password.request') }}">
                    Mot de passe oublié ?
                </a>
            </div>

            <button type="submit">Se connecter</button>
        </form>

        <div class="register-link">
            Pas encore de compte ?
            <a href="{{ route('store.register') }}">Créer mon compte</a>
        </div>

        <div class="footer">
            HAIDARAELECTRO · Espace client
        </div>
    </main>
</body>
</html>
