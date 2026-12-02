<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Créer mon compte | HAIDARAELECTRO</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 24px;
            background: #101D3A;
            font-family: Arial, sans-serif;
        }

        .register-card {
            width: 100%;
            max-width: 480px;
            padding: 38px 42px;
            border-radius: 20px;
            background: white;
            box-shadow: 0 24px 70px rgba(0,0,0,.25);
        }

        .brand {
            color: #101D3A;
            font-size: 23px;
            font-weight: 900;
            letter-spacing: -.5px;
        }

        .brand span {
            color: #2563EB;
        }

        h1 {
            margin: 28px 0 8px;
            color: #101D3A;
            font-size: 25px;
        }

        .subtitle {
            margin: 0 0 24px;
            color: #64748B;
            font-size: 14px;
            line-height: 1.6;
        }

        label {
            display: block;
            margin: 17px 0 8px;
            color: #334155;
            font-size: 13px;
            font-weight: 700;
        }

        input {
            display: block;
            width: 100%;
            padding: 14px;
            border: 1px solid #CBD5E1;
            border-radius: 9px;
            background: #fff;
            color: #1E293B;
            font-size: 14px;
        }

        input:focus {
            outline: 2px solid #2563EB;
            border-color: #2563EB;
        }

        button {
            width: 100%;
            margin-top: 25px;
            padding: 15px;
            border: 0;
            border-radius: 9px;
            background: #2563EB;
            color: white;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: background .2s;
        }

        button:hover {
            background: #1D4ED8;
        }

        .errors {
            margin: 18px 0;
            padding: 12px 15px;
            border-radius: 9px;
            background: #FEF2F2;
            color: #DC2626;
            font-size: 13px;
        }

        .errors p {
            margin: 5px 0;
        }

        .login-link {
            margin-top: 23px;
            text-align: center;
            color: #64748B;
            font-size: 13px;
        }

        .login-link a {
            color: #2563EB;
            font-weight: 700;
            text-decoration: none;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        .footer {
            margin-top: 25px;
            text-align: center;
            color: #94A3B8;
            font-size: 12px;
        }

        @media (max-width: 520px) {
            body {
                padding: 16px;
            }

            .register-card {
                padding: 30px 23px;
            }
        }
    </style>
</head>

<body>
    <main class="register-card">
        <div class="brand">HAIDARA<span>ELECTRO</span></div>

        <h1>Créer mon compte</h1>
        <p class="subtitle">
            Rejoignez HAIDARAELECTRO et profitez de nos produits
            et du suivi de vos commandes.
        </p>

        @if ($errors->any())
            <div class="errors" role="alert">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('store.register.submit') }}">
            @csrf

            <label for="name">Nom complet</label>
            <input
                id="name"
                type="text"
                name="name"
                value="{{ old('name') }}"
                autocomplete="name"
                placeholder="Votre nom complet"
                required
                autofocus
            >

            <label for="email">Adresse e-mail</label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                autocomplete="email"
                placeholder="exemple@email.com"
                required
            >

            <label for="password">Mot de passe (8 caractères minimum)</label>
            <input
                id="password"
                type="password"
                name="password"
                minlength="8"
                autocomplete="new-password"
                placeholder="Choisissez un mot de passe"
                required
            >

            <label for="password_confirmation">Confirmer le mot de passe</label>
            <input
                id="password_confirmation"
                type="password"
                name="password_confirmation"
                minlength="8"
                autocomplete="new-password"
                placeholder="Confirmez votre mot de passe"
                required
            >

            <button type="submit">Créer mon compte</button>
        </form>

        <div class="login-link">
            Déjà client ?
            <a href="{{ route('store.login') }}">Se connecter</a>
        </div>

        <div class="footer">
            HAIDARAELECTRO · Espace client
        </div>
    </main>
</body>
</html>
