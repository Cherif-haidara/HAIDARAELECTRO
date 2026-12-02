@extends('layouts.store')

@section('title', 'Mon compte — HAIDARAELECTRO')

@section('content')
<section class="section-container" style="max-width:760px;padding-top:55px;padding-bottom:70px">
    <span class="section-eyebrow">ESPACE CLIENT</span>
    <h2>Bonjour {{ auth()->user()->name }} !</h2>
    <p>Bienvenue dans votre espace personnel HAIDARAELECTRO.</p>

    @if (session('success'))
        <div style="color:#047857;margin:20px 0">
            {{ session('success') }}
        </div>
    @endif

    <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;padding:25px;margin:30px 0">
        <h3>Mes informations</h3>
        <p><strong>Nom complet :</strong> {{ auth()->user()->name }}</p>
        <p><strong>Adresse e-mail :</strong> {{ auth()->user()->email }}</p>
    </div>

    <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;padding:25px;margin-bottom:25px">
        <h3>Mes commandes</h3>
        <p>Le suivi de vos commandes sera disponible lors de la mise en place du module de gestion des commandes.</p>
    </div>

    <form method="POST" action="{{ route('store.logout') }}">
        @csrf
        <button type="submit" class="btn-primary">Se déconnecter</button>
    </form>
</section>
@endsection
