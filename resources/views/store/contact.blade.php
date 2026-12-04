@extends('layouts.store')

@section('title', 'Nous contacter — HAIDARAELECTRO')

@section('content')
<style>
.contact-page {
    padding: 55px 20px 75px;
}
.contact-panel {
    max-width: 1200px;
    margin: 0 auto;
    padding: 65px;
    border-radius: 22px;
    background: linear-gradient(115deg, #101957 0%, #102c91 58%, #1246c7 100%);
    color: #fff;
    display: grid;
    grid-template-columns: 0.9fr 1.1fr;
    gap: 55px;
    align-items: center;
    box-shadow: 0 20px 55px rgba(12, 35, 105, .18);
}
.contact-intro h1 {
    color: #fff;
    font-size: clamp(2.3rem, 4vw, 3.3rem);
    line-height: 1.15;
    margin: 0 0 15px;
    font-weight: 800;
}
.contact-intro > p {
    color: rgba(255,255,255,.85);
    font-size: 1.05rem;
    line-height: 1.7;
    margin-bottom: 35px;
}
.contact-details {
    display: grid;
    gap: 17px;
}
.contact-details a {
    color: #fff;
    text-decoration: none;
    font-weight: 600;
}
.contact-details a:hover {
    text-decoration: underline;
}
.contact-form {
    display: grid;
    gap: 17px;
}
.contact-form label {
    display: block;
    color: #fff;
    font-weight: 650;
    margin-bottom: 7px;
}
.contact-form input,
.contact-form textarea {
    width: 100%;
    box-sizing: border-box;
    border: 1px solid transparent;
    border-radius: 10px;
    padding: 14px 15px;
    background: #fff;
    color: #202020;
    font: inherit;
    outline: none;
}
.contact-form input {
    min-height: 49px;
}
.contact-form textarea {
    min-height: 145px;
    resize: vertical;
}
.contact-form input:focus,
.contact-form textarea:focus {
    border-color: #8db5ff;
    box-shadow: 0 0 0 3px rgba(255,255,255,.18);
}
.contact-form input::placeholder,
.contact-form textarea::placeholder {
    color: #777;
}
.contact-form .field-error {
    color: #ffe0e0;
    font-size: .88rem;
    margin-top: 5px;
}
.contact-form button {
    justify-self: start;
    border: 0;
    border-radius: 10px;
    background: #fff;
    color: #111;
    padding: 14px 20px;
    font-weight: 800;
    letter-spacing: .3px;
    cursor: pointer;
    transition: transform .2s, background .2s;
}
.contact-form button:hover {
    background: #e9efff;
    transform: translateY(-2px);
}
.contact-alert {
    max-width: 1200px;
    margin: 0 auto 20px;
    padding: 15px 20px;
    border-radius: 10px;
    background: #e7f8ed;
    color: #176534;
}
@media (max-width: 800px) {
    .contact-panel {
        grid-template-columns: 1fr;
        gap: 35px;
        padding: 35px 25px;
    }
}
@media (max-width: 480px) {
    .contact-page {
        padding: 25px 12px 45px;
    }
    .contact-panel {
        padding: 30px 20px;
        border-radius: 15px;
    }
}

.whatsapp-icon {
    width: 21px;
    height: 21px;
    flex-shrink: 0;
    color: #25D366;
    vertical-align: middle;
}
</style>

<section class="contact-page">
    @if (session('contact_success'))
        <div class="contact-alert" role="status">
            {{ session('contact_success') }}
        </div>
    @endif

    <div class="contact-panel">
        <div class="contact-intro">
            <h1>Besoin d’informations&nbsp;?</h1>
            <p>Contactez-nous ! Notre équipe vous répond rapidement.</p>

            <div class="contact-details">
                <a href="tel:+224621271027">☎ +224 621 27 10 27</a>
                <a href="https://wa.me/224621271027" target="_blank" rel="noopener">
                    <svg class="whatsapp-icon" viewBox="0 0 24 24" aria-hidden="true">
    <path fill="currentColor" d="M20.52 3.48A11.87 11.87 0 0 0 12.06 0C5.5 0 .16 5.34.16 11.9c0 2.1.55 4.15 1.6 5.96L.05 24l6.3-1.65a11.9 11.9 0 0 0 5.7 1.45h.01c6.56 0 11.9-5.34 11.9-11.9 0-3.18-1.24-6.17-3.44-8.42ZM12.06 21.8a9.87 9.87 0 0 1-5.03-1.38l-.36-.21-3.74.98 1-3.65-.24-.38a9.87 9.87 0 1 1 8.37 4.64Zm5.42-7.4c-.3-.15-1.77-.87-2.04-.97-.28-.1-.48-.15-.68.15-.2.3-.78.97-.95 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.47-2.4-1.48-.88-.78-1.48-1.75-1.65-2.05-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.38-.03-.53-.08-.15-.68-1.63-.93-2.23-.25-.59-.5-.5-.68-.51h-.58c-.2 0-.53.08-.8.38-.28.3-1.05 1.02-1.05 2.5s1.08 2.9 1.23 3.1c.15.2 2.12 3.24 5.13 4.54.72.31 1.28.5 1.72.64.72.23 1.37.2 1.88.12.57-.09 1.77-.72 2.02-1.42.25-.7.25-1.3.18-1.42-.08-.12-.28-.2-.58-.35Z"/>
</svg> WhatsApp Guinée : +224 621 27 10 27
                </a>
                <a href="https://wa.me/21658814437" target="_blank" rel="noopener">
                    <svg class="whatsapp-icon" viewBox="0 0 24 24" aria-hidden="true">
    <path fill="currentColor" d="M20.52 3.48A11.87 11.87 0 0 0 12.06 0C5.5 0 .16 5.34.16 11.9c0 2.1.55 4.15 1.6 5.96L.05 24l6.3-1.65a11.9 11.9 0 0 0 5.7 1.45h.01c6.56 0 11.9-5.34 11.9-11.9 0-3.18-1.24-6.17-3.44-8.42ZM12.06 21.8a9.87 9.87 0 0 1-5.03-1.38l-.36-.21-3.74.98 1-3.65-.24-.38a9.87 9.87 0 1 1 8.37 4.64Zm5.42-7.4c-.3-.15-1.77-.87-2.04-.97-.28-.1-.48-.15-.68.15-.2.3-.78.97-.95 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.47-2.4-1.48-.88-.78-1.48-1.75-1.65-2.05-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.38-.03-.53-.08-.15-.68-1.63-.93-2.23-.25-.59-.5-.5-.68-.51h-.58c-.2 0-.53.08-.8.38-.28.3-1.05 1.02-1.05 2.5s1.08 2.9 1.23 3.1c.15.2 2.12 3.24 5.13 4.54.72.31 1.28.5 1.72.64.72.23 1.37.2 1.88.12.57-.09 1.77-.72 2.02-1.42.25-.7.25-1.3.18-1.42-.08-.12-.28-.2-.58-.35Z"/>
</svg> WhatsApp Tunisie : +216 58 814 437
                </a>
                <a href="mailto:haidarawordbusy@gmail.com">
                    ✉ haidarawordbusy@gmail.com
                </a>
            </div>
        </div>

        <form class="contact-form" method="POST" action="{{ route('store.contact.send') }}">
            @csrf

            <div>
                <label for="contact-name">Nom</label>
                <input
                    id="contact-name"
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Votre nom"
                    maxlength="100"
                    autocomplete="name"
                    required
                >
                @error('name')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:15px">
                <div>
                    <label for="contact-email">Email</label>
                    <input
                        id="contact-email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="email@gmail.com"
                        maxlength="255"
                        autocomplete="email"
                        required
                    >
                    @error('email')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div>
                    <label for="contact-phone">Tél</label>
                    <input
                        id="contact-phone"
                        type="tel"
                        name="phone"
                        value="{{ old('phone') }}"
                        placeholder="+224 6..."
                        maxlength="30"
                        autocomplete="tel"
                        required
                    >
                    @error('phone')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div>
                <label for="contact-message">Message</label>
                <textarea
                    id="contact-message"
                    name="message"
                    placeholder="Rédigez votre message"
                    minlength="10"
                    maxlength="5000"
                    required
                >{{ old('message') }}</textarea>
                @error('message')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit">ENVOYER LE MESSAGE</button>
        </form>
    </div>
</section>
@endsection
