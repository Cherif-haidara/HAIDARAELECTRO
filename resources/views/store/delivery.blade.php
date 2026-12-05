@extends('layouts.store')

@section('title', 'Livraison en Guinée - HAIDARAELECTRO')

@section('description', 'Découvrez les modalités de livraison HAIDARAELECTRO : livraison gratuite à Conakry et frais communiqués avant confirmation pour les autres villes de Guinée.')

@section('content')

<style>
.delivery-page {
    color: #172554;
    padding-bottom: 80px;
}

.delivery-hero {
    padding: 95px 22px;
    text-align: center;
    color: white;
    background: linear-gradient(120deg, #101d3a, #1d318b 65%, #2563eb);
}

.delivery-hero .eyebrow {
    color: #bfdbfe;
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 2px;
    text-transform: uppercase;
}

.delivery-hero h1 {
    color: white;
    font-size: clamp(32px, 5vw, 50px);
    margin: 15px 0;
}

.delivery-hero p {
    max-width: 720px;
    margin: auto;
    color: #e2e8f0;
    font-size: 16px;
    line-height: 1.8;
}

.delivery-container {
    max-width: 1120px;
    margin: auto;
    padding: 60px 22px 0;
}

.delivery-intro {
    max-width: 800px;
    margin: auto;
    text-align: center;
}

.delivery-intro h2,
.delivery-section h2 {
    color: #101d3a;
    font-size: clamp(24px, 3vw, 32px);
    margin-bottom: 15px;
}

.delivery-intro p,
.delivery-section p {
    color: #64748b;
    font-size: 15px;
    line-height: 1.85;
}

.delivery-cards {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 22px;
    margin-top: 45px;
}

.delivery-card {
    padding: 30px;
    border: 1px solid #e2e8f0;
    border-radius: 18px;
    background: white;
    box-shadow: 0 12px 30px rgba(16,29,58,.06);
}

.delivery-card .icon {
    font-size: 30px;
    margin-bottom: 15px;
}

.delivery-card h3 {
    color: #14245f;
    font-size: 20px;
    margin-bottom: 12px;
}

.delivery-card p {
    color: #64748b;
    line-height: 1.8;
    font-size: 14px;
}

.delivery-highlight {
    display: inline-block;
    margin-top: 12px;
    padding: 8px 13px;
    border-radius: 30px;
    background: #eff6ff;
    color: #1d4ed8;
    font-weight: 800;
    font-size: 13px;
}

.delivery-section {
    margin-top: 65px;
}

.delivery-steps {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin-top: 25px;
}

.delivery-step {
    padding: 24px;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    background: #f8fafc;
}

.delivery-step span {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: #1d318b;
    color: white;
    font-weight: bold;
    margin-bottom: 14px;
}

.delivery-step h3 {
    color: #14245f;
    font-size: 17px;
    margin-bottom: 9px;
}

.delivery-step p {
    font-size: 14px;
}

.delivery-note {
    margin-top: 35px;
    padding: 25px;
    border-left: 4px solid #2563eb;
    border-radius: 10px;
    background: #eff6ff;
}

.delivery-note strong {
    color: #1e3a8a;
}

.delivery-note p {
    margin-top: 8px;
    color: #475569;
    line-height: 1.8;
}

.delivery-contact {
    margin-top: 60px;
    padding: 40px 25px;
    border-radius: 20px;
    background: #101d3a;
    color: white;
    text-align: center;
}

.delivery-contact h2 {
    color: white;
    font-size: 27px;
    margin-bottom: 12px;
}

.delivery-contact p {
    color: #cbd5e1;
    line-height: 1.8;
}

.delivery-contact-links {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 12px;
    margin-top: 24px;
}

.delivery-contact-links a {
    display: inline-block;
    padding: 13px 20px;
    border-radius: 9px;
    background: #2563eb;
    color: white;
    font-weight: 700;
    text-decoration: none;
}

.delivery-contact-links a:hover {
    background: #1d4ed8;
}

@media (max-width: 700px) {
    .delivery-hero {
        padding: 70px 20px;
    }

    .delivery-cards,
    .delivery-steps {
        grid-template-columns: 1fr;
    }

    .delivery-container {
        padding-top: 42px;
    }
}
</style>

<div class="delivery-page">

    <section class="delivery-hero">
        <div class="eyebrow">HAIDARAELECTRO · Guinée</div>
        <h1>Livraison partout en Guinée</h1>
        <p>
            Vos produits préférés, livrés avec simplicité.
            Nous organisons la livraison de vos commandes à Conakry
            et dans les autres villes de Guinée.
        </p>
    </section>

    <div class="delivery-container">

        <section class="delivery-intro">
            <h2>Notre engagement livraison</h2>
            <p>
                Chez HAIDARAELECTRO, nous souhaitons rendre vos achats
                simples et pratiques. Chaque commande est suivie avec
                attention, de sa confirmation jusqu'à sa livraison.
            </p>
        </section>

        <section class="delivery-cards">

            <article class="delivery-card">
                <div class="icon">📍</div>
                <h3>Livraison à Conakry</h3>
                <p>
                    Pour les commandes destinées à Conakry,
                    la livraison est offerte.
                </p>
                <span class="delivery-highlight">Livraison gratuite</span>
            </article>

            <article class="delivery-card">
                <div class="icon">🚚</div>
                <h3>Livraison dans les autres villes</h3>
                <p>
                    Nous proposons la livraison dans les autres
                    villes de Guinée. Les frais varient selon
                    la destination et sont communiqués avant
                    toute confirmation définitive.
                </p>
                <span class="delivery-highlight">Tarif communiqué à l'avance</span>
            </article>

        </section>

        <section class="delivery-section">
            <h2>Comment fonctionne la livraison ?</h2>
            <p>
                Voici les principales étapes de traitement de votre commande.
            </p>

            <div class="delivery-steps">

                <article class="delivery-step">
                    <span>1</span>
                    <h3>Passez votre commande</h3>
                    <p>
                        Choisissez vos produits et indiquez
                        vos coordonnées ainsi que votre destination.
                    </p>
                </article>

                <article class="delivery-step">
                    <span>2</span>
                    <h3>Confirmation des frais</h3>
                    <p>
                        Pour les destinations hors Conakry,
                        notre équipe vous communique les frais
                        de livraison. Vous pouvez accepter ou refuser
                        avant la confirmation définitive.
                    </p>
                </article>

                <article class="delivery-step">
                    <span>3</span>
                    <h3>Préparation et livraison</h3>
                    <p>
                        Après confirmation, votre commande est
                        préparée puis confiée au service de livraison.
                        Vous pouvez suivre son évolution depuis
                        votre espace client.
                    </p>
                </article>

            </div>
        </section>

        <section class="delivery-section">
            <h2>Suivi de votre commande</h2>
            <p>
                Connectez-vous à votre espace client pour consulter
                le statut de votre commande et les informations
                disponibles sur sa livraison.
            </p>

            <div class="delivery-note">
                <strong>À savoir</strong>
                <p>
                    Pour les commandes hors Conakry, aucun frais
                    supplémentaire n'est appliqué sans vous avoir
                    communiqué le montant et obtenu votre accord.
                    La commande est ensuite confirmée selon les
                    modalités prévues.
                </p>
            </div>
        </section>

        <section class="delivery-contact">
            <h2>Une question sur votre livraison ?</h2>
            <p>
                Notre équipe est disponible pour vous accompagner
                et répondre à vos questions.
            </p>

            <div class="delivery-contact-links">
                <a href="https://wa.me/224621271027"
                   target="_blank" rel="noopener noreferrer">
                    WhatsApp Guinée
                </a>

                <a href="https://wa.me/21658814437"
                   target="_blank" rel="noopener noreferrer">
                    WhatsApp Tunisie
                </a>

                <a href="{{ route('store.contact') }}">
                    Nous contacter
                </a>
            </div>
        </section>

    </div>
</div>

@endsection
