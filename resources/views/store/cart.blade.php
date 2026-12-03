@extends('layouts.store')

@section('title', 'Mon panier — HAIDARAELECTRO')

@section('content')
<section class="section-container" style="padding-top:55px;padding-bottom:70px">

    <span class="section-eyebrow">VOTRE SÉLECTION</span>
    <h2>Mon panier</h2>

    @if(session('success'))
        <div style="padding:14px;background:#DCFCE7;color:#166534;border-radius:10px;margin:20px 0">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div style="padding:14px;background:#FEE2E2;color:#991B1B;border-radius:10px;margin:20px 0">
            {{ session('error') }}
        </div>
    @endif

    @if($items->isEmpty())

        <div class="empty-products" style="margin-top:30px">
            <div class="empty-products-icon">🛒</div>
            <h3>Votre panier est vide</h3>
            <p>Découvrez nos produits et ajoutez vos articles préférés.</p>
            <a href="{{ route('store.products') }}" class="btn-primary" style="margin-top:15px">
                Continuer mes achats
            </a>
        </div>

    @else

        <div style="margin-top:30px;display:grid;gap:18px">

            @foreach($items as $item)
                <article style="display:grid;grid-template-columns:100px 1fr;gap:20px;padding:20px;border:1px solid #E2E8F0;border-radius:14px;background:white">

                    <div style="height:100px;background:#F8FAFC;border-radius:10px;display:flex;align-items:center;justify-content:center;overflow:hidden">
                        @if($item['product']->primaryImage)
                            <img
                                src="{{ \Illuminate\Support\Facades\Storage::url($item['product']->primaryImage->image_path) }}"
                                alt="{{ $item['product']->name }}"
                                style="width:100%;height:100%;object-fit:contain"
                            >
                        @else
                            <span style="font-size:35px">📦</span>
                        @endif
                    </div>

                    <div>
                        <h3 style="color:#101D3A;margin:0 0 8px">
                            {{ $item['product']->name }}
                        </h3>

                        @if($item['discount_amount'] > 0)
                            <p style="margin:8px 0;color:#64748B;text-decoration:line-through;font-size:14px">
                                {{ number_format((int)$item['product']->selling_price, 0, ',', ' ') }} GNF
                            </p>
                            <p style="color:#DC2626;font-size:13px;font-weight:800;margin:4px 0">
                                PROMOTION
                            </p>
                            <p style="color:#2563EB;font-weight:800;margin:4px 0">
                                {{ number_format((int)$item['product']->discounted_price, 0, ',', ' ') }} GNF
                            </p>
                        @else
                            <p style="color:#2563EB;font-weight:800">
                                {{ number_format((int)$item['product']->selling_price, 0, ',', ' ') }} GNF
                            </p>
                        @endif

                        <p style="color:#64748B;font-size:13px">
                            Stock disponible : {{ $item['available'] }}
                        </p>

                        @if(!$item['is_available'])
                            <p style="color:#DC2626;font-weight:700">
                                Stock insuffisant pour cette quantité.
                            </p>
                        @endif

                        <form action="{{ route('store.cart.update', $item['product']) }}" method="POST" style="display:flex;gap:10px;align-items:center;flex-wrap:wrap">
                            @csrf

                            <input
                                type="number"
                                name="quantity"
                                value="{{ $item['quantity'] }}"
                                min="1"
                                max="99"
                                required
                                style="width:75px;padding:9px;border:1px solid #CBD5E1;border-radius:8px"
                            >

                            <button type="submit" class="btn-primary" style="border:0;padding:10px 15px;cursor:pointer">
                                Modifier
                            </button>
                        </form>

                        <form action="{{ route('store.cart.remove', $item['product']) }}" method="POST" style="margin-top:10px">
                            @csrf
                            @method('DELETE')

                            <button type="submit" style="border:0;background:none;color:#DC2626;cursor:pointer;font-weight:700">
                                Supprimer
                            </button>
                        </form>

                        @if($item['discount_amount'] > 0)
                            <p style="margin-top:12px;color:#64748B;font-size:13px">
                                Remise : -{{ number_format($item['discount_amount'], 0, ',', ' ') }} GNF
                            </p>
                        @endif
                        <p style="margin-top:8px;font-weight:800;color:#101D3A">
                            Sous-total : {{ number_format($item['subtotal'], 0, ',', ' ') }} GNF
                        </p>
                    </div>
                </article>
            @endforeach

        </div>

        <div style="margin-top:30px;padding:24px;background:#F8FAFC;border-radius:14px;text-align:right">
            @if($discountTotal > 0)
                <p style="color:#64748B">
                    Sous-total normal :
                    {{ number_format($regularTotal, 0, ',', ' ') }} GNF
                </p>
                <p style="color:#DC2626;font-weight:700">
                    Réductions :
                    -{{ number_format($discountTotal, 0, ',', ' ') }} GNF
                </p>
            @endif
            <p style="color:#64748B">Total du panier</p>
            <h2 style="color:#2563EB">
                {{ number_format($total, 0, ',', ' ') }} GNF
            </h2>

            @php
                $hasUnavailable = $items->contains(fn ($item) => !$item['is_available']);
            @endphp

            @if($hasUnavailable)
                <button type="button" disabled
                    style="display:inline-block;margin-top:15px;padding:13px 22px;border:0;border-radius:9px;background:#94A3B8;color:white;font-weight:700;cursor:not-allowed">
                    Commande indisponible — stock insuffisant
                </button>
                <p style="font-size:13px;color:#DC2626;margin-top:8px">
                    Modifiez les quantités des articles concernés avant de continuer.
                </p>
            @else
                <a href="{{ route('store.checkout') }}"
                   style="display:inline-block;margin-top:15px;padding:14px 24px;border-radius:9px;background:#1D4ED8;color:white;text-decoration:none;font-weight:750">
                    Passer la commande →
                </a>
            @endif

            <a href="{{ route('store.products') }}" class="btn-primary" style="display:inline-block;margin-top:12px">
                Continuer mes achats
            </a>
        </div>

    @endif

</section>
@endsection
