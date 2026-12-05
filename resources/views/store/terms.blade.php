@extends('layouts.store')

@section('title', 'Conditions générales de vente — HAIDARAELECTRO')

@section('content')
<style>
.terms-page {
    padding: 55px 20px 80px;
    background: #f6f8fc;
}
.terms-hero {
    max-width: 1150px;
    margin: 0 auto 35px;
    padding: 55px 45px;
    border-radius: 22px;
    color: #fff;
    background: linear-gradient(115deg, #101957 0%, #102c91 58%, #1246c7 100%);
    box-shadow: 0 18px 45px rgba(12,35,105,.15);
}
.terms-hero h1 {
    color: #fff;
    font-size: clamp(2rem, 4vw, 3rem);
    font-weight: 850;
    line-height: 1.15;
    margin: 0 0 15px;
}
.terms-hero p {
    color: rgba(255,255,255,.88);
    font-size: 1.05rem;
    line-height: 1.75;
    max-width: 760px;
    margin: 0;
}
.terms-container {
    max-width: 1150px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: 250px minmax(0, 1fr);
    gap: 25px;
    align-items: start;
}
.terms-nav, .terms-content {
    background: #fff;
    border: 1px solid #e8edf5;
    border-radius: 17px;
    box-shadow: 0 8px 25px rgba(20,40,90,.045);
}
.terms-nav {
    padding: 22px;
    position: sticky;
    top: 25px;
}
.terms-nav h2 {
    font-size: 1rem;
    color: #101957;
    margin: 0 0 15px;
}
.terms-nav a {
    display: block;
    color: #536078;
    text-decoration: none;
    font-size: .9rem;
    padding: 9px 0;
    border-bottom: 1px solid #f0f2f7;
}
.terms-nav a:hover {
    color: #1646c5;
}
.terms-content {
    padding: 35px 40px;
}
.terms-section {
    padding: 0 0 27px;
    margin: 0 0 27px;
    border-bottom: 1px solid #edf0f5;
    scroll-margin-top: 25px;
}
.terms-section:last-child {
    border-bottom: 0;
    margin-bottom: 0;
    padding-bottom: 0;
}
.terms-section h2 {
    color: #101957;
    font-size: 1.22rem;
    font-weight: 800;
    margin: 0 0 13px;
}
.terms-section p, .terms-section li {
    color: #566176;
    font-size: .96rem;
    line-height: 1.85;
}
.terms-section p {
    margin: 0 0 12px;
}
.terms-section ul {
    padding-left: 22px;
    margin: 10px 0;
}
.terms-section li {
    padding-left: 3px;
    margin-bottom: 7px;
}
.terms-highlight {
    background: #f0f5ff;
    border-left: 4px solid #2456d8;
    padding: 16px 19px;
    border-radius: 9px;
    margin: 16px 0;
    color: #263c70;
    line-height: 1.75;
}
.terms-contact {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    margin-top: 15px;
}
.terms-contact a {
    display: inline-block;
    padding: 11px 16px;
    border-radius: 9px;
    background: #123cae;
    color: #fff;
    text-decoration: none;
    font-weight: 700;
    font-size: .9rem;
}
.terms-contact a:hover {
    background: #0d2d89;
}
@media(max-width: 850px) {
    .terms-container {
        grid-template-columns: 1fr;
    }
    .terms-nav {
        position: static;
    }
    .terms-nav div {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0 15px;
    }
}
@media(max-width: 600px) {
    .terms-page {
        padding: 30px 13px 55px;
    }
    .terms-hero {
        padding: 35px 23px;
        border-radius: 16px;
    }
    .terms-content {
        padding: 25px 20px;
    }
    .terms-nav {
        padding: 18px;
    }
    .terms-nav div {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="terms-page">

    <header class="terms-hero">
        <h1>Conditions générales de vente</h1>
        <p>
            Bienvenue chez HAIDARAELECTRO. Ces conditions définissent
            les règles applicables à vos achats, aux paiements, à la
            livraison, aux retours et aux garanties de nos produits.
            Nous vous invitons à les lire avant toute commande.
        </p>
    </header>

    <div class="terms-container">

        <aside class="terms-nav">
            <h2>Sommaire</h2>
            <div>
                <a href="#objet">1. Objet et acceptation</a>
                <a href="#produits">2. Produits et disponibilité</a>
                <a href="#prix">3. Prix et paiement</a>
                <a href="#commande">4. Commandes</a>
                <a href="#livraison">5. Livraison</a>
                <a href="#retours">6. Retours et échanges</a>
                <a href="#garantie">7. Garanties</a>
                <a href="#responsabilite">8. Responsabilité</a>
                <a href="#donnees">9. Données personnelles</a>
                <a href="#reclamations">10. Réclamations et litiges</a>
                <a href="#contact">11. Contact</a>
            </div>
        </aside>

        <main class="terms-content">

            <section class="terms-section" id="objet">
                <h2>1. Objet et acceptation des conditions</h2>
                <p>
                    Les présentes conditions générales de vente encadrent
                    les ventes de produits réalisées par HAIDARAELECTRO
                    sur sa boutique en ligne.
                </p>
                <p>
                    Toute commande passée sur notre site implique la
                    consultation et l'acceptation des présentes conditions,
                    sous réserve des dispositions légales impératives
                    applicables.
                </p>
            </section>

            <section class="terms-section" id="produits">
                <h2>2. Produits et disponibilité</h2>
                <p>
                    HAIDARAELECTRO commercialise notamment des smartphones,
                    ordinateurs, accessoires électroniques, téléviseurs
                    et appareils électroménagers.
                </p>
                <ul>
                    <li>Les descriptions et caractéristiques sont présentées avec le plus grand soin.</li>
                    <li>Les photographies sont destinées à illustrer les produits.</li>
                    <li>La disponibilité est confirmée lors du traitement de la commande.</li>
                    <li>En cas d'indisponibilité, le client est informé des solutions possibles.</li>
                </ul>
            </section>

            <section class="terms-section" id="prix">
                <h2>3. Prix et modalités de paiement</h2>
                <p>
                    Les prix affichés sur la boutique sont exprimés en
                    francs guinéens (GNF), sauf indication contraire.
                </p>
                <p>
                    Le montant définitif d'une commande comprend le prix
                    des produits, les éventuelles réductions et les frais
                    de livraison communiqués au client.
                </p>
                <div class="terms-highlight">
                    <strong>Mode de paiement proposé :</strong>
                    paiement à la livraison (contre remboursement).
                    Le client règle sa commande au moment de la réception,
                    selon les modalités confirmées par HAIDARAELECTRO.
                </div>
            </section>

            <section class="terms-section" id="commande">
                <h2>4. Commandes et confirmation</h2>
                <p>
                    Le client doit fournir des informations exactes,
                    notamment son nom, son numéro de téléphone, le nom
                    du destinataire et son adresse de livraison.
                </p>
                <p>
                    Après réception d'une commande, HAIDARAELECTRO procède
                    à sa vérification et à son traitement.
                </p>
                <ul>
                    <li>À Conakry, la commande est traitée avec livraison gratuite, sous réserve de disponibilité.</li>
                    <li>Pour les autres villes, la commande reste en attente de la proposition des frais de livraison.</li>
                    <li>La commande hors Conakry est confirmée après acceptation explicite des frais proposés par le client.</li>
                    <li>Le client peut refuser la proposition de livraison ; la commande concernée sera alors annulée.</li>
                </ul>
            </section>

            <section class="terms-section" id="livraison">
                <h2>5. Livraison</h2>
                <p>
                    HAIDARAELECTRO assure actuellement la livraison
                    uniquement sur le territoire de la République de Guinée.
                </p>
                <ul>
                    <li><strong>Conakry :</strong> livraison gratuite.</li>
                    <li><strong>Autres villes de Guinée :</strong> les frais sont calculés selon la destination et communiqués avant confirmation.</li>
                    <li>Le client doit fournir une adresse exacte et un numéro de téléphone joignable.</li>
                    <li>Les délais sont communiqués ou confirmés lors du traitement de la commande.</li>
                </ul>
                <p>
                    En cas de retard ou de difficulté de livraison,
                    le client peut contacter notre service clientèle
                    pour obtenir des informations sur sa commande.
                </p>
                <p>
                    Pour plus de détails, consultez notre
                    <a href="{{ route('store.delivery') }}">page dédiée à la livraison</a>.
                </p>
            </section>

            <section class="terms-section" id="retours">
                <h2>6. Retours, échanges et remboursements</h2>
                <p>
                    Nous souhaitons que chaque client soit satisfait
                    de son achat. Toute réclamation concernant un produit
                    doit être adressée à notre service clientèle.
                </p>
                <ul>
                    <li><strong>Produit défectueux :</strong> le client peut demander une vérification, une réparation, un échange ou un remboursement selon la situation et les règles applicables.</li>
                    <li><strong>Produit non conforme à la commande :</strong> HAIDARAELECTRO étudiera la demande et proposera une solution appropriée.</li>
                    <li><strong>Produit endommagé à la réception :</strong> il est recommandé de signaler le problème dès que possible et de joindre des photographies.</li>
                    <li><strong>Changement d'avis :</strong> un retour pour convenance personnelle est soumis à l'examen et à l'accord préalable de HAIDARAELECTRO, dans le respect des droits légaux du consommateur.</li>
                </ul>
                <div class="terms-highlight">
                    Pour faciliter le traitement d'une réclamation, le client
                    est invité à conserver le produit, son emballage,
                    ses accessoires et sa preuve d'achat.
                    Les délais de signalement recommandés ne limitent pas
                    les droits prévus par la législation applicable.
                </div>
                <p>
                    Lorsqu'un défaut ou une erreur est imputable à
                    HAIDARAELECTRO, les frais raisonnables de retour
                    sont pris en charge par l'entreprise.
                </p>
                <p>
                    Tout remboursement accepté est effectué selon des
                    modalités convenues avec le client et conformément
                    aux règles applicables.
                </p>
            </section>

            <section class="terms-section" id="garantie">
                <h2>7. Garanties des produits</h2>
                <p>
                    Les produits bénéficient des garanties légales
                    applicables ainsi que, le cas échéant, de la garantie
                    commerciale indiquée sur la fiche du produit ou dans
                    les documents remis au client.
                </p>
                <p>
                    La garantie commerciale, lorsqu'elle existe, peut
                    prévoir des conditions particulières selon le produit,
                    le fabricant ou le fournisseur.
                </p>
                <p>
                    Les dommages résultant notamment d'une mauvaise
                    utilisation, d'un accident, d'une modification non
                    autorisée ou d'un défaut d'entretien peuvent être
                    exclus de la garantie commerciale, sans préjudice
                    des garanties légales applicables.
                </p>
                <p>
                    Pour toute demande de garantie, le client doit
                    contacter HAIDARAELECTRO en précisant la référence
                    de sa commande et le problème constaté.
                </p>
            </section>

            <section class="terms-section" id="responsabilite">
                <h2>8. Responsabilité</h2>
                <p>
                    Le client est responsable de l'exactitude des
                    informations fournies lors de sa commande et doit
                    prendre les précautions nécessaires pour permettre
                    la réception du produit.
                </p>
                <p>
                    HAIDARAELECTRO s'engage à traiter les commandes
                    avec sérieux et diligence. Sa responsabilité ne
                    saurait toutefois être écartée lorsqu'elle est
                    engagée en vertu des dispositions légales applicables.
                </p>
            </section>

            <section class="terms-section" id="donnees">
                <h2>9. Données personnelles</h2>
                <p>
                    Les informations communiquées lors d'une commande
                    sont utilisées notamment pour le traitement des achats,
                    la livraison, le suivi des commandes et le service
                    clientèle.
                </p>
                <p>
                    HAIDARAELECTRO s'engage à prendre des mesures
                    raisonnables pour protéger les informations de ses
                    clients et à les traiter conformément aux règles
                    applicables en matière de protection des données.
                </p>
            </section>

            <section class="terms-section" id="reclamations">
                <h2>10. Réclamations et règlement des litiges</h2>
                <p>
                    Pour toute difficulté liée à une commande, un produit,
                    un paiement ou une livraison, le client est invité
                    à contacter directement HAIDARAELECTRO afin de
                    rechercher une solution amiable.
                </p>
                <p>
                    À défaut de résolution amiable, le litige sera traité
                    par les autorités ou juridictions compétentes,
                    conformément au droit applicable en République de Guinée.
                </p>
                <p>
                    Aucune disposition des présentes conditions ne prive
                    le consommateur des droits qui lui sont reconnus
                    par les règles impératives applicables.
                </p>
            </section>

            <section class="terms-section" id="contact">
                <h2>11. Service clientèle et contact</h2>
                <p>
                    Notre équipe reste disponible pour répondre aux
                    questions concernant les commandes, les livraisons,
                    les retours et les garanties.
                </p>
                <ul>
                    <li><strong>Téléphone / WhatsApp Guinée :</strong> +224 621 271 027</li>
                    <li><strong>WhatsApp Tunisie :</strong> +216 58 814 437</li>
                    <li><strong>E-mail :</strong> haidarawordbusy@gmail.com</li>
                </ul>
                <div class="terms-contact">
                    <a href="https://wa.me/224621271027" target="_blank" rel="noopener">WhatsApp Guinée</a>
                    <a href="mailto:haidarawordbusy@gmail.com">Nous écrire</a>
                    <a href="{{ route('store.contact') }}">Page contact</a>
                </div>
            </section>

        </main>
    </div>
</div>
@endsection
