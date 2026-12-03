@extends('layouts.store')

@section('title', 'Nos catégories — HAIDARAELECTRO')

@section('content')
<section class="categories-section section-container" style="padding-top:45px">
    <div class="section-heading">
        <div>
            <span class="section-eyebrow">EXPLOREZ NOTRE UNIVERS</span>
            <h2>Toutes nos catégories</h2>
            <p>Choisissez une catégorie pour découvrir les produits disponibles.</p>
        </div>
    </div>

    <div class="categories-grid">
        @forelse($categories as $category)
            <a href="{{ route('store.category', $category->slug) }}"
               class="category-card category-photo-card">

                <div class="category-card-media">
                    @if($category->image)
                        <img
                            src="{{ asset('storage/' . $category->image) }}"
                            alt="{{ $category->name }}"
                            loading="lazy"
                        >
                    @else
                        <div class="category-image-placeholder">
                            <span>Photo à ajouter</span>
                        </div>
                    @endif
                    <div class="category-photo-overlay"></div>
                </div>

                <div class="category-card-content">
                    <h3>{{ $category->name }}</h3>

                    @if($category->children->isNotEmpty())
                        <p class="category-subcategories">
                            {{ $category->children->take(4)->pluck('name')->implode(' · ') }}
                        </p>
                    @endif

                    <span class="category-explore">Explorer la catégorie →</span>
                </div>
            </a>
        @empty
            <p>Aucune catégorie disponible pour le moment.</p>
        @endforelse
    </div>
</section>
@endsection
