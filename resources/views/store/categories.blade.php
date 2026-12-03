@extends('layouts.store')

@section('title', 'Nos catégories — HAIDARAELECTRO')

@section('content')
<section class="categories-section categories-page section-container">

    <div class="section-heading categories-page-heading">
        <div>
            <span class="section-eyebrow">HAIDARAELECTRO · NOS UNIVERS</span>
            <h2>Explorez nos univers</h2>
            <p>Découvrez notre sélection de produits technologiques et d'équipements pour votre quotidien.</p>
        </div>
    </div>

    <div class="categories-grid">
        @forelse($categories as $category)
            <a href="{{ route('store.category', $category->slug) }}"
               class="category-horizontal-card">

                <div class="category-horizontal-image">
                    @if($category->image)
                        <img
                            src="{{ asset('storage/' . $category->image) }}"
                            alt="{{ $category->name }}"
                            loading="lazy"
                        >
                    @else
                        <div class="category-horizontal-placeholder">
                            HAIDARAELECTRO
                        </div>
                    @endif
                </div>

                <div class="category-horizontal-overlay"></div>

                <div class="category-horizontal-content">
                    <h3>{{ $category->name }}</h3>
                    <span>
                        {{ $category->children->count() }}
                        sous-catégories
                    </span>
                </div>

                <span class="category-horizontal-arrow" aria-hidden="true">↗</span>
            </a>
        @empty
            <p>Aucune catégorie disponible pour le moment.</p>
        @endforelse
    </div>

</section>
@endsection
