@extends('layouts.store')

@section('title', ($product->meta_title ?: $product->name) . ' — HAIDARAELECTRO')

@section('content')
<style>
    .product-detail {
        max-width: 1180px;
        margin: auto;
        padding: 45px 20px 75px;
    }

    .product-breadcrumb {
        margin-bottom: 28px;
        color: #64748B;
        font-size: 14px;
    }

    .product-breadcrumb a {
        color: #2563EB;
        text-decoration: none;
    }

    .product-detail-grid {
        display: grid;
        grid-template-columns: 1.05fr 0.95fr;
        gap: 55px;
        align-items: start;
    }

    .product-gallery-main {
        height: 470px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 25px;
        background: #F8FAFC;
        border: 1px solid #E2E8F0;
        border-radius: 18px;
    }

    .product-gallery-main img {
        width: 100%;
        height: 100%;
        object-fit: contain;
    }

    .product-gallery-thumbnails {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        margin-top: 16px;
    }

    .product-gallery-thumbnail {
        width: 82px;
        height: 82px;
        padding: 5px;
        background: white;
        border: 2px solid #E2E8F0;
        border-radius: 10px;
        cursor: pointer;
    }

    .product-gallery-thumbnail.active {
        border-color: #2563EB;
    }

    .product-gallery-thumbnail img {
        width: 100%;
        height: 100%;
        object-fit: contain;
    }

    .product-detail-info {
        padding-top: 12px;
    }

    .product-detail-category {
        color: #2563EB;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 1px;
        text-transform: uppercase;
    }

    .product-detail-info h1 {
        margin: 12px 0;
        color: #101D3A;
        font-size: 34px;
        line-height: 1.25;
    }

    .product-detail-brand {
        margin-bottom: 20px;
        color: #64748B;
    }

    .product-detail-price {
        margin: 24px 0;
        color: #2563EB;
        font-size: 30px;
        font-weight: 900;
    }

    .product-detail-old-price {
        color: #94A3B8;
        font-size: 17px;
        text-decoration: line-through;
        font-weight: 600;
        margin-bottom: 5px;
    }

    .product-detail-promo-price {
        color: #DC2626;
        font-size: 32px;
        font-weight: 900;
    }

    .product-detail-savings {
        display: inline-block;
        margin-top: 8px;
        padding: 7px 12px;
        background: #FEF2F2;
        color: #B91C1C;
        border-radius: 7px;
        font-size: 13px;
        font-weight: 800;
    }

    .product-detail-description {
        margin-top: 25px;
        color: #475569;
        line-height: 1.8;
        white-space: pre-line;
    }

    .product-detail-reference {
        margin-top: 25px;
        padding: 16px;
        background: #F8FAFC;
        border-radius: 10px;
        color: #64748B;
        font-size: 13px;
    }

    .product-detail-back {
        display: inline-block;
        margin-top: 30px;
        color: #2563EB;
        font-weight: 700;
        text-decoration: none;
    }

    @media (max-width: 760px) {
        .product-detail {
            padding: 28px 15px 50px;
        }

        .product-detail-grid {
            grid-template-columns: 1fr;
            gap: 28px;
        }

        .product-gallery-main {
            height: 340px;
        }

        .product-detail-info h1 {
            font-size: 27px;
        }

        .product-detail-price {
            font-size: 26px;
        }
    }
</style>

<section class="product-detail">
    <div class="product-breadcrumb">
        <a href="{{ route('home') }}">Accueil</a>
        /
        <a href="{{ route('store.products') }}">Produits</a>
        @if($product->category)
            / <a href="{{ route('store.category', $product->category) }}">{{ $product->category->name }}</a>
        @endif
        / {{ $product->name }}
    </div>

    <div class="product-detail-grid">
        <div class="product-gallery">
            <div class="product-gallery-main">
                @if($product->images->isNotEmpty())
                    <img
                        id="main-product-image"
                        src="{{ \Illuminate\Support\Facades\Storage::url(($product->primaryImage ?? $product->images->first())->image_path) }}"
                        alt="{{ $product->name }}"
                    >
                @else
                    <div class="product-image-placeholder">
                        <span>📦</span>
                    </div>
                @endif
            </div>

            @if($product->images->count() > 1)
                <div class="product-gallery-thumbnails">
                    @foreach($product->images as $image)
                        <button
                            type="button"
                            class="product-gallery-thumbnail {{ $image->is_primary ? 'active' : '' }}"
                            onclick="changeProductImage(this, '{{ \Illuminate\Support\Facades\Storage::url($image->image_path) }}')"
                            aria-label="Afficher la photo {{ $loop->iteration }}"
                        >
                            <img
                                src="{{ \Illuminate\Support\Facades\Storage::url($image->image_path) }}"
                                alt="{{ $image->alt_text ?: $product->name }}"
                            >
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="product-detail-info">
            @if($product->category)
                <div class="product-detail-category">{{ $product->category->name }}</div>
            @endif

            <h1>{{ $product->name }}</h1>

            @if($product->brand)
                <div class="product-detail-brand">
                    Marque : <strong>{{ $product->brand->name }}</strong>
                </div>
            @endif

            @if($product->discount_amount > 0)
                <div class="product-detail-price">
                    <div class="product-detail-old-price">
                        {{ number_format((int) $product->selling_price, 0, ',', ' ') }} GNF
                    </div>
                    <div class="product-detail-promo-price">
                        {{ number_format((int) $product->discounted_price, 0, ',', ' ') }} GNF
                    </div>
                    <div class="product-detail-savings">
                        Vous économisez {{ number_format((int) $product->discount_amount, 0, ',', ' ') }} GNF
                    </div>
                </div>
            @else
                <div class="product-detail-price">
                    {{ number_format((int) $product->selling_price, 0, ',', ' ') }} GNF
                </div>
            @endif

            <form action="{{ route('store.cart.add', $product) }}" method="POST" style="margin-top:25px">
                @csrf

                <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap">
                    <label for="product-quantity" style="font-weight:700;color:#101D3A">
                        Quantité :
                    </label>

                    <input
                        type="number"
                        id="product-quantity"
                        name="quantity"
                        value="1"
                        min="1"
                        max="99"
                        required
                        style="width:85px;padding:12px;border:1px solid #CBD5E1;border-radius:9px"
                    >

                    <button
                        type="submit"
                        class="btn-primary"
                        style="border:0;cursor:pointer;padding:14px 24px"
                    >
                        🛒 Ajouter au panier
                    </button>
                </div>
            </form>

            @if(session('success'))
                <p style="margin-top:15px;color:#15803D;font-weight:700">
                    {{ session('success') }}
                </p>
            @endif

            @if(session('error'))
                <p style="margin-top:15px;color:#DC2626;font-weight:700">
                    {{ session('error') }}
                </p>
            @endif

            @if($errors->any())
                <p style="margin-top:15px;color:#DC2626;font-weight:700">
                    {{ $errors->first() }}
                </p>
            @endif


            @if($product->short_description)
                <p class="product-detail-description">
                    {{ $product->short_description }}
                </p>
            @endif

            @if($product->description)
                <div class="product-detail-description">
                    {!! nl2br(e($product->description)) !!}
                </div>
            @endif

            <div class="product-detail-reference">
                Référence produit : <strong>{{ $product->sku }}</strong>
            </div>

            <a class="product-detail-back" href="{{ route('store.products') }}">
                ← Retour aux produits
            </a>
        </div>
    </div>
</section>

<script>
    function changeProductImage(button, imageUrl) {
        const mainImage = document.getElementById('main-product-image');

        if (!mainImage) return;

        mainImage.src = imageUrl;

        document.querySelectorAll('.product-gallery-thumbnail')
            .forEach(thumbnail => thumbnail.classList.remove('active'));

        button.classList.add('active');
    }
</script>
@endsection
