@extends('layouts.store')

@section('title', 'Mot de passe oublié — HAIDARAELECTRO')

@section('content')
<section class="section-container" style="max-width:560px;padding-top:55px;padding-bottom:70px">
    <span class="section-eyebrow">RÉCUPÉRATION DU COMPTE</span>
    <h2>Mot de passe oublié ?</h2>
    <p>Indiquez votre adresse e-mail pour recevoir un lien de réinitialisation.</p>

    @if (session('status'))
        <p style="color:#047857;margin-top:20px">{{ session('status') }}</p>
    @endif

    @if ($errors->any())
        <div style="color:#b91c1c;margin:20px 0">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('store.password.email') }}" style="margin-top:25px">
        @csrf

        <div style="margin-bottom:22px">
            <label for="email">Adresse e-mail</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" style="display:block;width:100%;padding:13px;margin-top:7px">
        </div>

        <button type="submit" class="btn-primary">Envoyer le lien</button>
    </form>

    <p style="margin-top:22px">
        <a href="{{ route('store.login') }}">Retour à la connexion</a>
    </p>
</section>
@endsection
