@extends('layouts.store')

@section('title', 'À propos de HAIDARAELECTRO')

@section('description', 'Découvrez HAIDARAELECTRO, votre boutique spécialisée dans les produits électroniques et électroménagers en Guinée.')

@section('content')
<style>
.about-page {
    color: #172554;
    padding-bottom: 80px;
}
.about-hero {
    padding: 100px 22px;
    text-align: center;
    color: white;
    background:
        linear-gradient(90deg, rgba(10, 25, 55, .88), rgba(16, 29, 58, .58) 55%, rgba(16, 29, 58, .18)),
        url('/images/about-electromenager-banner.png') center center / cover no-repeat;
}
.about-hero .eyebrow {
    color: #BFDBFE;
    font-size: 13px;
    font-weight: 800;
    letter-spacing: 2px;
    text-transform: uppercase;
}
.about-hero h1 {
    color: white;
    font-size: clamp(32px, 5vw, 52px);
    line-height: 1.15;
    margin: 15px 0;
}
.about-hero p {
    max-width: 720px;
    margin: auto;
    color: #E2E8F0;
    font-size: 17px;
    line-height: 1.8;
}
.about-container {
    max-width: 1120px;
    margin: auto;
    padding: 65px 22px 0;
}
.about-intro {
    max-width: 850px;
    margin: auto;
    text-align: center;
}
.about-intro h2,
.about-section h2 {
    color: #101D3A;
    font-size: clamp(25px, 3vw, 34px);
    margin-bottom: 18px;
}
.about-intro p,
.about-section p {
    color: #64748B;
    line-height: 1.9;
    font-size: 16px;
}
.about-cards {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 22px;
    margin-top: 55px;
}
.about-card {
    overflow: hidden;
    border: 1px solid #E2E8F0;
    border-radius: 18px;
    background: white;
    box-shadow: 0 12px 32px rgba(16,29,58,.07);
    transition: transform .25s ease, box-shadow .25s ease;
}
.about-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 18px 38px rgba(37,99,235,.13);
}
.about-card-image {
    display: block;
    width: 100%;
    height: 205px;
    object-fit: cover;
}
.about-card-content {
    padding: 25px;
}
.about-card h3 {
    color: #14245F;
    font-size: 20px;
    margin-bottom: 10px;
}
.about-card p {
    color: #64748B;
    line-height: 1.75;
    font-size: 15px;
}
.about-section {
    margin-top: 75px;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 55px;
    align-items: center;
}
.about-highlight {
    padding: 38px;
    border-radius: 18px;
    background: #F1F5F9;
}
.about-highlight h3 {
    color: #173B91;
    font-size: 22px;
    margin-bottom: 12px;
}
.about-cta {
    margin-top: 75px;
    padding: 45px 25px;
    border-radius: 18px;
    text-align: center;
    background: #101D3A;
    color: white;
}
.about-cta h2 {
    color: white;
    margin-bottom: 12px;
}
.about-cta p {
    color: #CBD5E1;
    margin-bottom: 25px;
}
.about-cta a {
    display: inline-block;
    padding: 13px 24px;
    border-radius: 9px;
    background: #2563EB;
    color: white;
    font-weight: 800;
}
.about-cta a:hover {
    background: #1D4ED8;
}
@media(max-width: 750px) {
    .about-hero {
        padding: 60px 20px;
    }
    .about-container {
        padding: 45px 18px 0;
    }
    .about-cards {
        grid-template-columns: 1fr;
        gap: 15px;
        margin-top: 35px;
    }
    .about-section {
        grid-template-columns: 1fr;
        gap: 25px;
        margin-top: 50px;
    }
    .about-highlight {
        padding: 27px 22px;
    }
    .about-cta {
        margin-top: 50px;
        padding: 35px 20px;
    }
}
</style>

<div class="about-page">

    <section class="about-hero">
        <div class="eyebrow">Bienvenue chez HAIDARAELECTRO</div>
        <h1>La technologie au service de votre quotidien.</h1>
        <p>
            Nous mettons à votre disposition une sélection de smartphones,
            ordinateurs, accessoires électroniques et appareils électroménagers
            pour simplifier votre vie.
        </p>
    </section>

    <div class="about-container">

        <section class="about-intro">
            <h2>Qui sommes-nous ?</h2>
            <p>
                HAIDARAELECTRO est une boutique spécialisée dans la vente
                de produits électroniques et électroménagers en Guinée.
                Notre ambition est de faciliter l'accès à la technologie
                grâce à une expérience d'achat simple, pratique et accessible.
            </p>
            <p>
                Nous souhaitons accompagner nos clients dans leurs choix
                en leur proposant des produits adaptés à leurs besoins
                et un service client à leur écoute.
            </p>
        </section>

        <section class="about-cards">
            <article class="about-card">
                <img class="about-card-image"
                     src="https://images.unsplash.com/photo-1519389950473-47ba0277781c?auto=format&fit=crop&w=900&q=85"
                     alt="Équipe travaillant sur des solutions technologiques"
                     loading="lazy">
                <div class="about-card-content">
                    <h3>Notre mission</h3>
                    <p>
                        Rendre les produits technologiques et électroménagers
                        plus accessibles et simplifier leur achat au quotidien.
                    </p>
                </div>
            </article>

            <article class="about-card">
                <img class="about-card-image"
                     src="{{ asset('images/vision-guinee.png') }}"
                     alt="Ville moderne représentant notre vision d'avenir"
                     loading="lazy">
                <div class="about-card-content">
                    <h3>Notre vision</h3>
                    <p>
                        Développer une expérience de commerce électronique
                        moderne et pratique, au service des clients en Guinée.
                    </p>
                </div>
            </article>

            <article class="about-card">
                <img class="about-card-image"
                     src="https://images.unsplash.com/photo-1521791136064-7986c2920216?auto=format&fit=crop&w=900&q=85"
                     alt="Poignée de main symbolisant la confiance et l'engagement"
                     loading="lazy">
                <div class="about-card-content">
                    <h3>Nos engagements</h3>
                    <p>
                        Placer la satisfaction du client, la clarté des informations
                        et la simplicité du parcours d'achat au cœur de notre démarche.
                    </p>
                </div>
            </article>
        </section>

        <section class="about-section">
            <div>
                <h2>Une expérience d'achat pensée pour vous</h2>
                <p>
                    Découvrez nos produits, comparez les informations
                    disponibles et effectuez votre commande directement
                    depuis notre boutique en ligne.
                </p>
                <p>
                    Nous proposons le paiement à la livraison et organisons
                    la livraison dans toute la Guinée, selon les modalités
                    applicables à votre destination.
                </p>
            </div>

            <div class="about-highlight">
                <h3>La technologie qui simplifie votre vie.</h3>
                <p>
                    Smartphones, ordinateurs, accessoires et électroménager :
                    HAIDARAELECTRO vous accompagne pour trouver les équipements
                    qui répondent à vos besoins.
                </p>
            </div>
        </section>

        <section class="about-cta">
            <h2>Prêt à découvrir notre boutique ?</h2>
            <p>Explorez notre sélection de produits et trouvez ce qu'il vous faut.</p>
            <a href="{{ route('store.products') }}">Découvrir nos produits</a>
        </section>

    </div>
</div>
@endsection
