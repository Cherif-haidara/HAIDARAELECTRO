<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Commande {{ $order->order_number }} | HAIDARAELECTRO</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: #F1F5F9;
            color: #1E293B;
            font-family: Arial, sans-serif;
        }

        main {
            max-width: 1450px;
            margin: 35px auto;
            padding: 0 24px 40px;
        }

        h1, h2, h3 { color: #101D3A; }

        h1 {
            margin: 0 0 8px;
            font-size: 27px;
        }

        h2 {
            margin: 0 0 20px;
            font-size: 18px;
        }

        .subtitle {
            color: #64748B;
            font-size: 13px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .button {
            display: inline-block;
            padding: 11px 16px;
            border-radius: 8px;
            background: #2563EB;
            color: white;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
        }

        .button-secondary {
            background: #E2E8F0;
            color: #334155;
        }

        .layout {
            display: grid;
            grid-template-columns: minmax(0, 1.7fr) minmax(280px, 1fr);
            gap: 20px;
            align-items: start;
        }

        .column {
            display: grid;
            gap: 20px;
            min-width: 0;
        }

        .card {
            padding: 22px;
            border: 1px solid #E2E8F0;
            border-radius: 13px;
            background: white;
            min-width: 0;
        }

        .status {
            display: inline-block;
            padding: 7px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .pending, .awaiting_shipping_fee { background: #FEF3C7; color: #92400E; }
        .awaiting_customer_confirmation { background: #FFEDD5; color: #9A3412; }
        .confirmed, .processing { background: #DBEAFE; color: #1E40AF; }
        .shipped { background: #E0E7FF; color: #4338CA; }
        .delivered, .paid, .succeeded { background: #DCFCE7; color: #166534; }
        .cancelled, .failed { background: #FEE2E2; color: #991B1B; }
        .partially_paid, .partially_refunded { background: #FFEDD5; color: #9A3412; }
        .refunded { background: #F3E8FF; color: #6B21A8; }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .info-label {
            margin-bottom: 6px;
            color: #64748B;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .info-value {
            color: #1E293B;
            font-size: 13px;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        .muted { color: #64748B; }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 570px;
            border-collapse: collapse;
        }

        th, td {
            padding: 13px 10px;
            border-bottom: 1px solid #E2E8F0;
            text-align: left;
            font-size: 12px;
        }

        th {
            background: #F8FAFC;
            color: #64748B;
            font-size: 10px;
            text-transform: uppercase;
        }

        td:last-child, th:last-child { text-align: right; }

        .product-name {
            color: #101D3A;
            font-weight: 700;
        }

        .totals {
            display: grid;
            gap: 13px;
            margin-top: 20px;
        }

        .total-line {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            font-size: 13px;
        }

        .grand-total {
            padding-top: 15px;
            border-top: 1px solid #E2E8F0;
            color: #101D3A;
            font-size: 18px;
            font-weight: 800;
        }

        .record {
            padding: 15px 0;
            border-bottom: 1px solid #E2E8F0;
        }

        .record:last-child { border-bottom: 0; }

        .record-title {
            margin-bottom: 7px;
            color: #101D3A;
            font-size: 13px;
            font-weight: 700;
        }

        .record-detail {
            color: #64748B;
            font-size: 12px;
            line-height: 1.7;
        }

        .empty {
            color: #94A3B8;
            font-size: 13px;
            padding: 12px 0;
        }

        @media(max-width: 900px) {
            .layout { grid-template-columns: 1fr; }
        }

        @media(max-width: 600px) {
            main { margin-top: 22px; padding: 0 14px 30px; }
            .topbar { align-items: flex-start; flex-direction: column; }
            .info-grid { grid-template-columns: 1fr; }
            .card { padding: 17px; }
            h1 { font-size: 22px; }
        }
    </style>
</head>
<body>

@include('admin.partials.navigation')

<main>
    <div class="topbar">
        <div>
            <h1>Commande {{ $order->order_number }}</h1>
            <div class="subtitle">
                Créée le {{ $order->created_at?->format('d/m/Y à H:i') }}
            </div>
        </div>

        <div style="display:flex; gap:10px; flex-wrap:wrap;">
            <a href="{{ route('admin.orders.pdf', $order->id) }}" class="button">
                Télécharger le PDF
            </a>

            <a href="{{ route('admin.orders.index') }}" class="button button-secondary">
                ← Retour aux commandes
            </a>
        </div>
    </div>

    <div class="layout">
        <div class="column">

            <section class="card">
                <h2>Articles commandés</h2>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Produit</th>
                                <th>Prix unitaire</th>
                                <th>Quantité</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($order->items as $item)
                                <tr>
                                    <td>
                                        <div class="product-name">{{ $item->product_name }}</div>
                                        <div class="muted">
                                            {{ $item->product_sku ?: 'Sans référence SKU' }}
                                        </div>
                                    </td>
                                    <td>
                                        {{ number_format($item->unit_price, 0, ',', ' ') }}
                                        {{ $order->currency }}
                                    </td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>
                                        <strong>
                                            {{ number_format($item->line_total, 0, ',', ' ') }}
                                            {{ $order->currency }}
                                        </strong>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4">Aucun article associé à cette commande.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="totals">
                    <div class="total-line">
                        <span class="muted">Sous-total articles</span>
                        <strong>{{ number_format($order->items_subtotal, 0, ',', ' ') }} {{ $order->currency }}</strong>
                    </div>

                    <div class="total-line">
                        <span class="muted">Réductions</span>
                        <strong>{{ number_format($order->discount_total, 0, ',', ' ') }} {{ $order->currency }}</strong>
                    </div>

                    <div class="total-line">
                        <span class="muted">Livraison</span>
                        <strong>
                            @if($order->status === 'awaiting_shipping_fee')
                                À déterminer
                            @else
                                {{ number_format($order->shipping_fee, 0, ',', ' ') }} {{ $order->currency }}
                            @endif
                        </strong>
                    </div>

                    <div class="total-line grand-total">
                        <span>
                            {{ $order->status === 'awaiting_shipping_fee'
                                ? 'Sous-total provisoire'
                                : 'Total commande' }}
                        </span>
                        <span>{{ number_format($order->grand_total, 0, ',', ' ') }} {{ $order->currency }}</span>
                    </div>

                    <div class="total-line">
                        <span class="muted">Montant encaissé</span>
                        <strong>{{ number_format($order->amount_paid, 0, ',', ' ') }} {{ $order->currency }}</strong>
                    </div>

                    <div class="total-line">
                        <span class="muted">Montant remboursé</span>
                        <strong>{{ number_format($order->amount_refunded, 0, ',', ' ') }} {{ $order->currency }}</strong>
                    </div>
                </div>
            </section>

            <section class="card">
                <h2>Informations client</h2>

                <div class="info-grid">
                    <div>
                        <div class="info-label">Nom du client</div>
                        <div class="info-value">{{ $order->customer_name }}</div>
                    </div>

                    <div>
                        <div class="info-label">Téléphone</div>
                        <div class="info-value">{{ $order->customer_phone }}</div>
                    </div>

                    <div>
                        <div class="info-label">Adresse e-mail</div>
                        <div class="info-value">{{ $order->customer_email ?: 'Non renseignée' }}</div>
                    </div>

                    <div>
                        <div class="info-label">Compte client</div>
                        <div class="info-value">
                            {{ $order->user ? 'Client enregistré' : 'Commande invité' }}
                        </div>
                    </div>
                </div>
            </section>

            <section class="card">
                <h2>Adresse de livraison</h2>

                <div class="info-grid">
                    <div>
                        <div class="info-label">Destinataire</div>
                        <div class="info-value">{{ $order->recipient_name }}</div>
                    </div>

                    <div>
                        <div class="info-label">Téléphone destinataire</div>
                        <div class="info-value">
                            {{ $order->deliveries->first()?->recipient_phone ?: $order->customer_phone }}
                        </div>
                    </div>

                    <div>
                        <div class="info-label">Adresse</div>
                        <div class="info-value">
                            {{ $order->shipping_address_line1 }}<br>
                            {{ $order->shipping_address_line2 }}
                        </div>
                    </div>

                    <div>
                        <div class="info-label">Ville et région</div>
                        <div class="info-value">
                            {{ $order->shipping_city }}
                            {{ $order->shipping_region ? ', '.$order->shipping_region : '' }}
                        </div>
                    </div>

                    <div>
                        <div class="info-label">Pays</div>
                        <div class="info-value">{{ $order->shipping_country }}</div>
                    </div>

                    <div>
                        <div class="info-label">Entrepôt</div>
                        <div class="info-value">
                            {{ $order->warehouse?->name ?? 'Non renseigné' }}
                        </div>
                    </div>
                </div>

                @if($order->customer_note)
                    <div style="margin-top:20px;">
                        <div class="info-label">Note du client</div>
                        <div class="info-value">{{ $order->customer_note }}</div>
                    </div>
                @endif

                @if($order->admin_note)
                    <div style="margin-top:20px;">
                        <div class="info-label">Note administrative</div>
                        <div class="info-value">{{ $order->admin_note }}</div>
                    </div>
                @endif
            </section>

            <section class="card">
                <h2>Historique de la commande</h2>

                @forelse($order->statusHistories as $history)
                    <div class="record">
                        <div class="record-title">
                            {{ $history->from_status ?: 'Création' }}
                            →
                            {{ $history->to_status }}
                        </div>
                        <div class="record-detail">
                            {{ $history->created_at?->format('d/m/Y à H:i') }}
                            ·
                            {{ $history->changedBy?->name ?? 'Système' }}
                        </div>
                        @if($history->notes)
                            <div class="record-detail">{{ $history->notes }}</div>
                        @endif
                    </div>
                @empty
                    <div class="empty">Aucun historique disponible.</div>
                @endforelse
            </section>
        </div>

        <div class="column">

            <section class="card">
                <h2>État de la commande</h2>

                <div class="info-label">Statut actuel</div>
                <p>
                    <span class="status {{ $order->status }}">
                        {{ [
                            'pending' => 'En attente',
                            'awaiting_shipping_fee' => 'En attente du devis',
                            'awaiting_customer_confirmation' => 'En attente de l’accord client',
                            'confirmed' => 'Confirmée',
                            'processing' => 'En traitement',
                            'shipped' => 'Expédiée',
                            'delivered' => 'Livrée',
                            'cancelled' => 'Annulée',
                        ][$order->status] ?? $order->status }}
                    </span>
                </p>

                <div class="info-label">Statut du paiement</div>
                <p>
                    <span class="status {{ $order->payment_status }}">
                        {{ [
                            'pending' => 'En attente',
                            'partially_paid' => 'Partiellement payé',
                            'paid' => 'Payé',
                            'failed' => 'Échoué',
                            'refunded' => 'Remboursé',
                            'partially_refunded' => 'Partiellement remboursé',
                        ][$order->payment_status] ?? $order->payment_status }}
                    </span>
                </p>

                <div class="info-label">Date de confirmation</div>
                <div class="info-value">
                    {{ $order->confirmed_at?->format('d/m/Y à H:i') ?? 'Non confirmée' }}
                </div>

                <div class="info-label" style="margin-top:15px;">Date de livraison</div>
                <div class="info-value">
                    {{ $order->delivered_at?->format('d/m/Y à H:i') ?? 'Non livrée' }}
                </div>

                <div style="margin-top:22px; border-top:1px solid #E2E8F0; padding-top:18px;">
                    <h3 style="font-size:14px;">Actions administrateur</h3>

                    @if($order->status === 'awaiting_shipping_fee')
                        <div style="padding:13px;margin:12px 0;background:#FFF7ED;border:1px solid #FED7AA;border-radius:8px;">
                            <strong style="display:block;color:#9A3412;font-size:13px;margin-bottom:6px;">
                                Devis de livraison à préparer
                            </strong>
                            <p class="record-detail" style="margin:0 0 12px;">
                                Saisissez les frais correspondant à la destination du client.
                                Le montant final lui sera ensuite soumis pour accord.
                            </p>

                            <form method="POST"
                                  action="{{ route('admin.orders.shipping-fee', $order->id) }}">
                                @csrf

                                <label class="info-label" for="shipping_fee">
                                    Frais de livraison (GNF)
                                </label>
                                <input
                                    id="shipping_fee"
                                    type="number"
                                    name="shipping_fee"
                                    min="0"
                                    max="2000000000"
                                    step="1"
                                    required
                                    value="{{ old('shipping_fee', $order->shipping_fee) }}"
                                    placeholder="Ex. 50000"
                                    style="width:100%;padding:11px;margin:5px 0 12px;border:1px solid #CBD5E1;border-radius:7px;"
                                >

                                <button class="button" type="submit"
                                    style="border:0;cursor:pointer;width:100%;">
                                    Enregistrer les frais et préparer la proposition
                                </button>
                            </form>
                        </div>
                    @endif

                    @if($order->status === 'awaiting_customer_confirmation')
                        <div style="padding:15px;margin:12px 0;background:#EFF6FF;border:1px solid #BFDBFE;border-radius:9px;">
                            <strong style="display:block;color:#1E40AF;font-size:14px;margin-bottom:8px;">
                                Proposition prête à envoyer au client
                            </strong>

                            <p class="record-detail" style="margin:0 0 12px;">
                                Le devis est enregistré. Envoyez-le au client pour qu'il puisse
                                accepter ou refuser la proposition depuis son téléphone.
                                Le lien sécurisé expire dans 72 heures.
                            </p>

                            @if($whatsappUrl)
                                <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer"
                                   class="button"
                                   style="display:block;text-align:center;background:#15803D;margin-bottom:10px;">
                                    Ouvrir WhatsApp et envoyer le devis
                                </a>
                            @else
                                <p class="record-detail" style="color:#B91C1C;">
                                    Numéro de téléphone absent ou invalide. Vérifiez les coordonnées du client.
                                </p>
                            @endif

                            @if($shippingQuoteUrl)
                                <button type="button" class="button button-secondary"
                                    onclick="navigator.clipboard.writeText(@js($shippingQuoteUrl)).then(() => this.textContent = 'Lien copié')"
                                    style="width:100%;border:0;cursor:pointer;">
                                    Copier le lien sécurisé
                                </button>
                            @endif
                        </div>
                    @endif

                    @if(session('success'))
                        <div style="padding:12px; margin:12px 0; background:#DCFCE7; color:#166534; border-radius:8px; font-size:13px;">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div style="padding:12px; margin:12px 0; background:#FEE2E2; color:#991B1B; border-radius:8px; font-size:13px;">
                            @foreach($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    @endif

                    @if($order->status === 'pending')
                        <form method="POST" action="{{ route('admin.orders.confirm', $order->id) }}" style="margin:12px 0;">
                            @csrf
                            <button class="button" type="submit" style="border:0; cursor:pointer; width:100%;">
                                Confirmer la commande
                            </button>
                        </form>
                    @endif

                    @if($order->status === 'confirmed')
                        <form method="POST" action="{{ route('admin.orders.prepare', $order->id) }}" style="margin:12px 0;">
                            @csrf
                            <button class="button" type="submit" style="border:0; cursor:pointer; width:100%;">
                                Démarrer la préparation
                            </button>
                        </form>
                    @endif

                    @if($order->status === 'processing')
                        <form method="POST" action="{{ route('admin.orders.ship', $order->id) }}" style="margin:12px 0;">
                            @csrf
                            <label class="info-label">Transporteur</label>
                            <input name="carrier" maxlength="100" placeholder="Nom du transporteur"
                                style="width:100%;padding:10px;margin:5px 0 12px;border:1px solid #CBD5E1;border-radius:7px;">

                            <label class="info-label">Numéro de suivi</label>
                            <input name="tracking_number" maxlength="150" placeholder="Numéro de suivi"
                                style="width:100%;padding:10px;margin:5px 0 12px;border:1px solid #CBD5E1;border-radius:7px;">

                            <button class="button" type="submit" style="border:0; cursor:pointer; width:100%;">
                                Enregistrer l'expédition
                            </button>
                        </form>
                    @endif

                    @if($order->status === 'shipped')
                        <form method="POST" action="{{ route('admin.orders.deliver', $order->id) }}" style="margin:12px 0;">
                            @csrf
                            <button class="button" type="submit" style="border:0; cursor:pointer; width:100%;">
                                Confirmer la livraison
                            </button>
                        </form>
                    @endif

                    @if($order->status === 'delivered' && $order->payment_status !== 'paid')
                        <form method="POST" action="{{ route('admin.orders.collect-cash', $order->id) }}" style="margin:12px 0;">
                            @csrf
                            <label class="info-label">Note d'encaissement (facultative)</label>
                            <textarea name="notes" rows="2" placeholder="Ex. Espèces reçues par le livreur"
                                style="width:100%;padding:10px;margin:5px 0 12px;border:1px solid #CBD5E1;border-radius:7px;"></textarea>

                            <button class="button" type="submit" style="border:0; cursor:pointer; width:100%; background:#15803D;">
                                Enregistrer l'argent reçu
                            </button>
                        </form>
                    @endif

                    @if(in_array($order->status, ['pending', 'confirmed', 'processing'], true))
                        <form method="POST" action="{{ route('admin.orders.cancel', $order->id) }}"
                            onsubmit="return confirm('Confirmer l’annulation de cette commande et la libération du stock réservé ?');"
                            style="margin:18px 0 0;">
                            @csrf
                            <button type="submit"
                                style="width:100%;padding:11px;border:1px solid #DC2626;border-radius:8px;background:white;color:#B91C1C;font-weight:700;cursor:pointer;">
                                Annuler la commande
                            </button>
                        </form>
                    @endif

                    @if(in_array($order->status, ['delivered', 'cancelled'], true))
                        <p class="subtitle">Aucune autre transition de commande n'est disponible.</p>
                    @endif
                </div>
            </section>

            <section class="card">
                <h2>Paiements</h2>

                @forelse($order->payments as $payment)
                    <div class="record">
                        <div class="record-title">
                            {{ strtoupper(str_replace('_', ' ', $payment->payment_method)) }}
                        </div>

                        <div class="record-detail">
                            Montant : {{ number_format($payment->amount, 0, ',', ' ') }} {{ $payment->currency }}<br>
                            Statut : <span class="status {{ $payment->status }}">{{ $payment->status }}</span><br>
                            Référence : {{ $payment->payment_reference ?: 'Non renseignée' }}<br>
                            Encaissé le : {{ $payment->paid_at?->format('d/m/Y à H:i') ?? 'Non encaissé' }}
                        </div>

                        @foreach($payment->transactions as $transaction)
                            <div class="record-detail" style="margin-top:10px;">
                                Transaction : {{ $transaction->type }}<br>
                                État : {{ $transaction->status }}<br>
                                Montant : {{ number_format($transaction->amount, 0, ',', ' ') }} {{ $transaction->currency }}<br>
                                Référence fournisseur :
                                {{ $transaction->provider_transaction_id ?: 'Non renseignée' }}
                            </div>
                        @endforeach
                    </div>
                @empty
                    <div class="empty">Aucun paiement enregistré.</div>
                @endforelse
            </section>

            <section class="card">
                <h2>Livraison et suivi</h2>

                @forelse($order->deliveries as $delivery)
                    <div class="record">
                        <div class="record-title">{{ $delivery->delivery_number }}</div>

                        <div class="record-detail">
                            Statut :
                            <span class="status {{ $delivery->status }}">{{ $delivery->status }}</span><br>
                            Transporteur : {{ $delivery->carrier ?: 'Non renseigné' }}<br>
                            Numéro de suivi : {{ $delivery->tracking_number ?: 'Non renseigné' }}<br>
                            Mode : {{ $delivery->delivery_method ?: 'Non renseigné' }}<br>
                            Frais : {{ number_format($delivery->delivery_fee, 0, ',', ' ') }} GNF<br>
                            Expédiée le : {{ $delivery->shipped_at?->format('d/m/Y à H:i') ?? 'Non expédiée' }}<br>
                            Livrée le : {{ $delivery->delivered_at?->format('d/m/Y à H:i') ?? 'Non livrée' }}
                        </div>

                        @if($delivery->notes)
                            <p class="record-detail">{{ $delivery->notes }}</p>
                        @endif

                        @if($delivery->failure_reason)
                            <p class="record-detail">{{ $delivery->failure_reason }}</p>
                        @endif
                    </div>
                @empty
                    <div class="empty">Aucune livraison enregistrée.</div>
                @endforelse
            </section>
        </div>
    </div>
</main>

</body>
</html>
