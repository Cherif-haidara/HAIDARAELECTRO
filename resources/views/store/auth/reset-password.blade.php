@extends('layouts.store')

@section('title', 'Nouveau mot de passe — HAIDARAELECTRO')

@section('content')
<section class="section-container" style="max-width:560px;padding-top:55px;padding-bottom:70px">
    <span class="section-eyebrow">SÉCURITÉ DU COMPTE</span>
    <h2>Choisir un nouveau mot de passe</h2>
    <p>Saisissez et confirmez votre nouveau mot de passe.</p>

    @if ($errors->any())
        <div style="color:#b91c1c;margin:20px 0">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('store.password.update') }}" style="margin-top:25px">
        @csrf

        <input type="hidden" name="token" value="{{ $token }}">

        <div style="margin-bottom:18px">
            <label for="email">Adresse e-mail</label>
            <input id="email" name="email" type="email" value="{{ old('email', $email) }}" required autocomplete="email" style="display:block;width:100%;padding:13px;margin-top:7px">
        </div>

        <div style="margin-bottom:18px">
            <label for="password">Nouveau mot de passe</label>
            <input id="password" name="password" type="password" required minlength="8" autocomplete="new-password" style="display:block;width:100%;padding:13px;margin-top:7px">
        </div>

        <div style="margin-bottom:22px">
            <label for="password_confirmation">Confirmer le nouveau mot de passe</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required minlength="8" autocomplete="new-password" style="display:block;width:100%;padding:13px;margin-top:7px">
        </div>

        <button type="submit" class="btn-primary">Enregistrer le nouveau mot de passe</button>
    </form>
</section>
@endsection
