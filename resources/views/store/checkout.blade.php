@extends('layouts.store')

@section('title', 'Finaliser ma commande')

@section('content')
@php
    $customer = auth()->user();
    $hasUnavailable = collect($items)->contains(fn ($item) => !$item['is_available']);
@endphp

<style>
    .checkout-page{max-width:1180px;margin:40px auto;padding:0 20px 60px;color:#172033}
    .checkout-heading{margin-bottom:28px}
    .checkout-heading h1{font-size:30px;margin:0 0 8px;font-weight:800}
    .checkout-heading p{color:#64748b;margin:0}
    .checkout-grid{display:grid;grid-template-columns:minmax(0,1.5fr) minmax(300px,.8fr);gap:28px;align-items:start}
    .checkout-panel{background:#fff;border:1px solid #e5eaf1;border-radius:16px;padding:26px;box-shadow:0 8px 25px rgba(15,23,42,.04);margin-bottom:20px}
    .checkout-panel h2{font-size:19px;margin:0 0 20px;font-weight:750}
    .checkout-fields{display:grid;grid-template-columns:1fr 1fr;gap:16px}
    .checkout-field{display:flex;flex-direction:column;gap:7px}
    .checkout-field.full{grid-column:1/-1}
    .checkout-field label{font-size:13px;font-weight:650;color:#334155}
    .checkout-field input,.checkout-field textarea{width:100%;border:1px solid #dbe2ea;border-radius:9px;padding:12px 13px;font:inherit;font-size:14px;outline:none;background:#fff}
    .checkout-field input:focus,.checkout-field textarea:focus{border-color:#2563eb;box-shadow:0 0 0 3px rgba(37,99,235,.1)}
    .checkout-field textarea{min-height:90px;resize:vertical}
    .checkout-required{color:#dc2626}
    .checkout-error{color:#dc2626;font-size:12px}
    .checkout-summary-item{display:flex;justify-content:space-between;gap:14px;padding:13px 0;border-bottom:1px solid #edf0f4;font-size:14px}
    .checkout-summary-item:last-child{border-bottom:0}
    .checkout-product-name{font-weight:650}
    .checkout-muted{font-size:12px;color:#64748b;margin-top:4px}
    .checkout-total{display:flex;justify-content:space-between;gap:12px;padding-top:18px;margin-top:8px;border-top:1px solid #e5eaf1;font-weight:800;font-size:18px}
    .checkout-payment{border:1px solid #bfdbfe;background:#eff6ff;padding:16px;border-radius:12px}
    .checkout-payment strong{display:block;margin-bottom:5px}
    .checkout-payment p{margin:0;color:#475569;font-size:13px;line-height:1.5}
    .checkout-submit{width:100%;border:0;border-radius:10px;padding:15px;background:#1d4ed8;color:white;font-size:15px;font-weight:750;cursor:pointer;margin-top:20px}
    .checkout-submit:hover{background:#1e40af}
    .checkout-submit:disabled{background:#94a3b8;cursor:not-allowed}
    .checkout-alert{padding:14px 16px;border-radius:10px;background:#fef2f2;color:#991b1b;margin-bottom:20px}
    .checkout-back{display:inline-block;color:#1d4ed8;text-decoration:none;font-weight:650;margin-bottom:18px}
    @media(max-width:800px){.checkout-grid{grid-template-columns:1fr}.checkout-page{margin-top:25px}.checkout-panel{padding:20px}}
    @media(max-width:520px){.checkout-fields{grid-template-columns:1fr}.checkout-field.full{grid-column:auto}.checkout-heading h1{font-size:25px}}
</style>

<div class="checkout-page">
    <a class="checkout-back" href="{{ route('store.cart') }}">← Retour au panier</a>

    <div class="checkout-heading">
        <h1>Finaliser ma commande</h1>
        <p>Renseignez les informations nécessaires pour recevoir votre commande.</p>
    </div>

    @if ($errors->any())
        <div class="checkout-alert">
            <strong>Veuillez corriger les informations suivantes :</strong>
            <ul style="margin:8px 0 0;padding-left:20px">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('store.checkout.store') }}">
        @csrf

        <div class="checkout-grid">
            <div>
                <section class="checkout-panel">
                    <h2>1. Informations du client</h2>
                    <div class="checkout-fields">
                        <div class="checkout-field">
                            <label for="customer_name">Nom complet <span class="checkout-required">*</span></label>
                            <input id="customer_name" name="customer_name" value="{{ old('customer_name', $customer?->name) }}" required autocomplete="name">
                            @error('customer_name')<span class="checkout-error">{{ $message }}</span>@enderror
                        </div>

                        <div class="checkout-field">
                            <label for="customer_phone">Téléphone <span class="checkout-required">*</span></label>
                            <input id="customer_phone" name="customer_phone" value="{{ old('customer_phone') }}" required autocomplete="tel">
                            @error('customer_phone')<span class="checkout-error">{{ $message }}</span>@enderror
                        </div>

                        <div class="checkout-field full">
                            <label for="customer_email">Adresse e-mail</label>
                            <input id="customer_email" type="email" name="customer_email" value="{{ old('customer_email', $customer?->email) }}" autocomplete="email">
                            @error('customer_email')<span class="checkout-error">{{ $message }}</span>@enderror
                        </div>
                    </div>
                </section>

                <section class="checkout-panel">
                    <h2>2. Adresse de livraison</h2>
                    <div class="checkout-fields">
                        <div class="checkout-field">
                            <label for="recipient_name">Nom du destinataire <span class="checkout-required">*</span></label>
                            <input id="recipient_name" name="recipient_name" value="{{ old('recipient_name', $customer?->name) }}" required>
                            @error('recipient_name')<span class="checkout-error">{{ $message }}</span>@enderror
                        </div>

                        <div class="checkout-field">
                            <label for="recipient_phone">Téléphone du destinataire <span class="checkout-required">*</span></label>
                            <input id="recipient_phone" name="recipient_phone" value="{{ old('recipient_phone') }}" required>
                            @error('recipient_phone')<span class="checkout-error">{{ $message }}</span>@enderror
                        </div>

                        <div class="checkout-field full">
                            <label for="shipping_address_line1">Adresse <span class="checkout-required">*</span></label>
                            <input id="shipping_address_line1" name="shipping_address_line1" value="{{ old('shipping_address_line1') }}" required placeholder="Quartier, rue, numéro...">
                            @error('shipping_address_line1')<span class="checkout-error">{{ $message }}</span>@enderror
                        </div>

                        <div class="checkout-field full">
                            <label for="shipping_address_line2">Complément d'adresse</label>
                            <input id="shipping_address_line2" name="shipping_address_line2" value="{{ old('shipping_address_line2') }}">
                            @error('shipping_address_line2')<span class="checkout-error">{{ $message }}</span>@enderror
                        </div>

                        <div class="checkout-field">
                            <label for="shipping_city">Ville <span class="checkout-required">*</span></label>
                            <input id="shipping_city" name="shipping_city" value="{{ old('shipping_city') }}" required>
                            @error('shipping_city')<span class="checkout-error">{{ $message }}</span>@enderror
                        </div>

                        <div class="checkout-field">
                            <label for="shipping_region">Région / Préfecture</label>
                            <input id="shipping_region" name="shipping_region" value="{{ old('shipping_region') }}">
                            @error('shipping_region')<span class="checkout-error">{{ $message }}</span>@enderror
                        </div>

                        <div class="checkout-field">
                            <label for="shipping_postal_code">Code postal</label>
                            <input id="shipping_postal_code" name="shipping_postal_code" value="{{ old('shipping_postal_code') }}">
                            @error('shipping_postal_code')<span class="checkout-error">{{ $message }}</span>@enderror
                        </div>

                        <div class="checkout-field">
                            <label for="shipping_country">Pays <span class="checkout-required">*</span></label>
                            <input id="shipping_country" name="shipping_country" value="{{ old('shipping_country', 'Guinée') }}" required>
                            @error('shipping_country')<span class="checkout-error">{{ $message }}</span>@enderror
                        </div>

                        <div class="checkout-field full">
                            <label for="customer_note">Instructions ou note de livraison</label>
                            <textarea id="customer_note" name="customer_note" placeholder="Précisions utiles pour la livraison...">{{ old('customer_note') }}</textarea>
                            @error('customer_note')<span class="checkout-error">{{ $message }}</span>@enderror
                        </div>
                    </div>
                </section>

                <section class="checkout-panel">
                    <h2>3. Mode de paiement</h2>
                    <div class="checkout-payment">
                        <strong>💵 Paiement à la livraison</strong>
                        <p>Vous réglez votre commande en espèces au moment de la réception. Aucun paiement en ligne n'est effectué sur cette page.</p>
                    </div>
                    <input type="hidden" name="payment_method" value="cash_on_delivery">
                </section>
            </div>

            <aside>
                <section class="checkout-panel">
                    <h2>Récapitulatif de la commande</h2>

                    @foreach ($items as $item)
                        <div class="checkout-summary-item">
                            <div>
                                <div class="checkout-product-name">{{ $item['product']->name }}</div>
                                <div class="checkout-muted">Quantité : {{ $item['quantity'] }}</div>
                                @if($item['discount_amount'] > 0)
                                    <div class="checkout-muted" style="text-decoration:line-through">
                                        {{ number_format($item['regular_subtotal'], 0, ',', ' ') }} GNF
                                    </div>
                                    <div style="color:#DC2626;font-size:12px;font-weight:700">
                                        Remise : -{{ number_format($item['discount_amount'], 0, ',', ' ') }} GNF
                                    </div>
                                @endif
                                @unless ($item['is_available'])
                                    <div class="checkout-error">Stock insuffisant</div>
                                @endunless
                            </div>
                            <strong>{{ number_format($item['subtotal'], 0, ',', ' ') }} GNF</strong>
                        </div>
                    @endforeach

                    <div class="checkout-summary-item">
                        <span>Sous-total</span>
                        <strong>{{ number_format($regularTotal, 0, ',', ' ') }} GNF</strong>
                    </div>
                    @if($discountTotal > 0)
                        <div class="checkout-summary-item">
                            <span style="color:#DC2626">Réductions</span>
                            <strong style="color:#DC2626">
                                -{{ number_format($discountTotal, 0, ',', ' ') }} GNF
                            </strong>
                        </div>
                    @endif
                    <div class="checkout-summary-item">
                        <span>Livraison</span>
                        <strong>Conakry : gratuite</strong>
                    </div>
                    <p class="checkout-muted">
                        Pour les autres villes de Guinée, les frais de livraison
                        seront calculés par notre équipe et soumis à votre accord
                        avant confirmation de la commande.
                    </p>
                    <div class="checkout-total">
                        <span>Sous-total hors livraison</span>
                        <span>{{ number_format($total, 0, ',', ' ') }} GNF</span>
                    </div>

                    @if ($hasUnavailable)
                        <button class="checkout-submit" type="button" disabled>Stock insuffisant</button>
                        <p class="checkout-muted">Retournez au panier pour modifier les quantités indisponibles.</p>
                    @else
                        <button class="checkout-submit" type="submit">Confirmer ma commande</button>
                    @endif
                </section>
            </aside>
        </div>
    </form>
</div>
@endsection
