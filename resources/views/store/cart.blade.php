@extends('layouts.store')

@section('title', 'Mon panier — HAIDARAELECTRO')

@section('content')
<section class="section-container" style="padding-top:55px;padding-bottom:70px">
    <span class="section-eyebrow">VOTRE SÉLECTION</span>
    <h2>Mon panier</h2>
    <div class="empty-products" style="margin-top:30px">
        <div class="empty-products-icon">🛒</div>
        <h3>Votre panier est prêt à être développé</h3>
        <p>Le panier et l'ajout de produits seront activés lors de la prochaine étape du développement commercial.</p>
        <a href="{{ route('store.products') }}" class="btn-primary" style="margin-top:15px">Continuer mes achats</a>
    </div>
</section>
@endsection
