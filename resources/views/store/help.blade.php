@extends('layouts.store')

@section('title', 'Aide et assistance — HAIDARAELECTRO')

@section('content')
<style>
.help-page {
    max-width: 1100px;
    margin: auto;
    padding: 65px 20px 85px;
}
.help-hero {
    padding: 55px 35px;
    border-radius: 20px;
    color: #fff;
    text-align: center;
    background: linear-gradient(115deg, #101957, #102c91 58%, #1246c7);
}
.help-hero h1 {
    color: #fff;
    font-size: clamp(2rem, 4vw, 3rem);
    margin: 0 0 12px;
}
.help-hero p {
    color: rgba(255,255,255,.88);
    margin: 0;
    line-height: 1.7;
}
.help-section {
    margin-top: 45px;
}
.help-section h2 {
    color: #14245f;
    margin-bottom: 20px;
}
.help-item {
    border: 1px solid #e5e9f2;
    border-radius: 12px;
    margin-bottom: 12px;
    background: #fff;
    overflow: hidden;
}
.help-item summary {
    padding: 19px 22px;
    cursor: pointer;
    font-weight: 700;
    color: #17265e;
}
.help-item p {
    padding: 0 22px 20px;
    margin: 0;
    color: #555;
    line-height: 1.75;
}
.help-contact {
    margin-top: 45px;
    padding: 30px;
    border-radius: 15px;
    background: #f2f5ff;
    text-align: center;
}
.help-contact h2 {
    color: #14245f;
}
.help-contact p {
    color: #555;
    line-height: 1.7;
}
.help-contact a {
    display: inline-block;
    margin: 8px;
    padding: 12px 18px;
    border-radius: 9px;
    text-decoration: none;
    font-weight: 700;
    background: #173da8;
    color: #fff;
}
.help-contact a:hover {
    background: #10266f;
}

.whatsapp-icon {
    width: 21px;
    height: 21px;
    flex-shrink: 0;
    color: #25D366;
    vertical-align: middle;
}
</style>

<section class="help-page">
    <div class="help-hero">
        <h1>Comment pouvons-nous vous aider ?</h1>
        <p>Retrouvez les réponses aux questions fréquentes concernant HAIDARAELECTRO.</p>
    </div>

    <div class="help-section">
        <h2>Commandes et achats</h2>

        <details class="help-item">
            <summary>Comment passer une commande ?</summary>
            <p>Parcourez notre boutique, choisissez vos produits, ajoutez-les au panier puis suivez les étapes de validation de votre commande.</p>
        </details>

        <details class="help-item">
            <summary>Dois-je créer un compte pour commander ?</summary>
            <p>Vous pouvez passer une commande sans créer de compte. Un espace client est également disponible pour consulter vos commandes lorsque vous utilisez votre compte.</p>
        </details>

        <details class="help-item">
            <summary>Comment suivre ma commande ?</summary>
            <p>Connectez-vous à votre espace client et consultez la rubrique « Mes commandes » pour retrouver les informations et le statut de vos commandes.</p>
        </details>
    </div>

    <div class="help-section">
        <h2>Paiement et livraison</h2>

        <details class="help-item">
            <summary>Comment effectuer le paiement ?</summary>
            <p>Le paiement à la livraison est le moyen de paiement actuellement proposé. Vous réglez votre commande lors de sa réception.</p>
        </details>

        <details class="help-item">
            <summary>Livrez-vous partout en Guinée ?</summary>
            <p>HAIDARAELECTRO propose la livraison dans toute la Guinée. Les modalités, frais et délais sont à confirmer selon votre destination au moment de la commande.</p>
        </details>

        <details class="help-item">
            <summary>Comment connaître le délai de livraison ?</summary>
            <p>Le délai dépend de votre destination et des modalités de livraison. Contactez notre service client pour obtenir des informations sur votre commande.</p>
        </details>
    </div>

    <div class="help-section">
        <h2>Réclamations et assistance</h2>

        <details class="help-item">
            <summary>Que faire si j'ai une question ou un problème avec ma commande ?</summary>
            <p>Contactez notre service client en indiquant votre numéro de commande et en décrivant votre demande. Notre équipe pourra vous orienter.</p>
        </details>

        <details class="help-item">
            <summary>Comment demander des informations sur un retour ou un produit ?</summary>
            <p>Contactez notre équipe avant toute démarche. Elle vous communiquera les modalités applicables à votre situation.</p>
        </details>
    </div>

    <div class="help-contact">
        <h2>Vous n'avez pas trouvé votre réponse ?</h2>
        <p>Notre équipe est disponible pour vous accompagner.</p>

        <a href="{{ route('store.contact') }}">Nous contacter</a>
        <a href="https://wa.me/224621271027" target="_blank" rel="noopener"><svg class="whatsapp-icon" viewBox="0 0 24 24" aria-hidden="true">
    <path fill="currentColor" d="M20.52 3.48A11.87 11.87 0 0 0 12.06 0C5.5 0 .16 5.34.16 11.9c0 2.1.55 4.15 1.6 5.96L.05 24l6.3-1.65a11.9 11.9 0 0 0 5.7 1.45h.01c6.56 0 11.9-5.34 11.9-11.9 0-3.18-1.24-6.17-3.44-8.42ZM12.06 21.8a9.87 9.87 0 0 1-5.03-1.38l-.36-.21-3.74.98 1-3.65-.24-.38a9.87 9.87 0 1 1 8.37 4.64Zm5.42-7.4c-.3-.15-1.77-.87-2.04-.97-.28-.1-.48-.15-.68.15-.2.3-.78.97-.95 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.47-2.4-1.48-.88-.78-1.48-1.75-1.65-2.05-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.38-.03-.53-.08-.15-.68-1.63-.93-2.23-.25-.59-.5-.5-.68-.51h-.58c-.2 0-.53.08-.8.38-.28.3-1.05 1.02-1.05 2.5s1.08 2.9 1.23 3.1c.15.2 2.12 3.24 5.13 4.54.72.31 1.28.5 1.72.64.72.23 1.37.2 1.88.12.57-.09 1.77-.72 2.02-1.42.25-.7.25-1.3.18-1.42-.08-.12-.28-.2-.58-.35Z"/>
</svg> WhatsApp Guinée : +224 621 27 10 27</a>
        <a href="https://wa.me/21658814437" target="_blank" rel="noopener"><svg class="whatsapp-icon" viewBox="0 0 24 24" aria-hidden="true">
    <path fill="currentColor" d="M20.52 3.48A11.87 11.87 0 0 0 12.06 0C5.5 0 .16 5.34.16 11.9c0 2.1.55 4.15 1.6 5.96L.05 24l6.3-1.65a11.9 11.9 0 0 0 5.7 1.45h.01c6.56 0 11.9-5.34 11.9-11.9 0-3.18-1.24-6.17-3.44-8.42ZM12.06 21.8a9.87 9.87 0 0 1-5.03-1.38l-.36-.21-3.74.98 1-3.65-.24-.38a9.87 9.87 0 1 1 8.37 4.64Zm5.42-7.4c-.3-.15-1.77-.87-2.04-.97-.28-.1-.48-.15-.68.15-.2.3-.78.97-.95 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.47-2.4-1.48-.88-.78-1.48-1.75-1.65-2.05-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.38-.03-.53-.08-.15-.68-1.63-.93-2.23-.25-.59-.5-.5-.68-.51h-.58c-.2 0-.53.08-.8.38-.28.3-1.05 1.02-1.05 2.5s1.08 2.9 1.23 3.1c.15.2 2.12 3.24 5.13 4.54.72.31 1.28.5 1.72.64.72.23 1.37.2 1.88.12.57-.09 1.77-.72 2.02-1.42.25-.7.25-1.3.18-1.42-.08-.12-.28-.2-.58-.35Z"/>
</svg> WhatsApp Tunisie : +216 58 814 437</a>
    </div>
</section>
@endsection
