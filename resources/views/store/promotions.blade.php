@extends('layouts.store')

@section('title', 'Promotions — HAIDARAELECTRO')

@section('content')
<section class="section-container" style="padding-top:55px;padding-bottom:70px">
    <span class="section-eyebrow">OFFRES SPÉCIALES</span>
    <h2>Nos promotions</h2>
    <div class="empty-products" style="margin-top:30px">
        <div class="empty-products-icon">%</div>
        <h3>Nos offres arrivent bientôt</h3>
        <p>Les promotions seront affichées ici dès que les prix promotionnels seront disponibles dans le catalogue.</p>
        <a href="{{ route('store.products') }}" class="btn-primary" style="margin-top:15px">Découvrir nos produits</a>
    </div>
</section>
@endsection
