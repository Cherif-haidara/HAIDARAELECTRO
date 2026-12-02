<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion administrateur | HAIDARAELECTRO</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0; min-height: 100vh; display: grid; place-items: center;
            padding: 24px; background: #101D3A; font-family: Arial, sans-serif;
        }
        .login-card {
            width: 100%; max-width: 440px; padding: 42px;
            border-radius: 20px; background: white;
            box-shadow: 0 24px 70px rgba(0,0,0,.25);
        }
        .brand { color: #101D3A; font-size: 23px; font-weight: 900; }
        .brand span { color: #2563EB; }
        h1 { margin: 32px 0 8px; color: #101D3A; font-size: 25px; }
        .subtitle { margin: 0 0 28px; color: #64748B; font-size: 14px; }
        label { display: block; margin: 18px 0 8px; color: #334155; font-size: 13px; font-weight: 700; }
        input[type=email], input[type=password] {
            width: 100%; padding: 14px; border: 1px solid #CBD5E1;
            border-radius: 9px; font-size: 14px;
        }
        input:focus { outline: 2px solid #2563EB; border-color: #2563EB; }
        .remember { display: flex; align-items: center; gap: 9px; margin: 18px 0; color: #475569; font-size: 13px; }
        button {
            width: 100%; padding: 15px; border: 0; border-radius: 9px;
            background: #2563EB; color: white; font-size: 15px;
            font-weight: 700; cursor: pointer;
        }
        button:hover { background: #1D4ED8; }
        .errors { color: #DC2626; font-size: 13px; }
        .footer { margin-top: 25px; text-align: center; color: #94A3B8; font-size: 12px; }
    </style>
</head>
<body>
    <main class="login-card">
        <div class="brand">HAIDARA<span>ELECTRO</span></div>
        <h1>Administration</h1>
        <p class="subtitle">Connectez-vous à votre espace sécurisé.</p>

        @if ($errors->any())
            <div class="errors" role="alert">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}">
            @csrf

            <label for="email">Adresse e-mail</label>
            <input id="email" type="email" name="email"
                   value="{{ old('email') }}" autocomplete="username" required autofocus>

            <label for="password">Mot de passe</label>
            <input id="password" type="password" name="password"
                   autocomplete="current-password" required>

            <label class="remember">
                <input type="checkbox" name="remember" value="1">
                Se souvenir de moi
            </label>

            <button type="submit">Se connecter</button>
        </form>

        <div class="footer">HAIDARAELECTRO · Espace privé</div>
    </main>
</body>
</html>
