<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mise à jour de votre commande</title>
</head>
<body style="margin:0;padding:30px 12px;background:#f4f6fb;font-family:Arial,sans-serif;color:#202943;">
    @php
        $labels = [
            'confirmed' => 'Confirmée',
            'shipped' => 'Expédiée',
            'delivered' => 'Livrée',
            'cancelled' => 'Annulée',
        ];

        $delivery = $order->deliveries->first();
    @endphp

    <div style="max-width:620px;margin:auto;background:#fff;border-radius:12px;overflow:hidden;">
        <div style="background:#172b87;padding:25px 30px;color:#fff;">
            <h1 style="margin:0;font-size:23px;">HAIDARAELECTRO</h1>
            <p style="margin:8px 0 0;color:#dce4ff;">Information concernant votre commande</p>
        </div>

        <div style="padding:30px;">
            <p>Bonjour {{ $order->customer_name }},</p>

            <p>Le statut de votre commande a été mis à jour.</p>

            <div style="background:#f4f6fb;border-radius:9px;padding:20px;margin:22px 0;">
                <p style="margin:0 0 10px;color:#68738d;font-size:13px;">NUMÉRO DE COMMANDE</p>
                <p style="margin:0 0 18px;font-size:19px;font-weight:bold;">
                    {{ $order->order_number }}
                </p>

                <p style="margin:0 0 8px;color:#68738d;font-size:13px;">NOUVEAU STATUT</p>
                <p style="margin:0;font-size:18px;font-weight:bold;color:#172b87;">
                    {{ $labels[$order->status] ?? $order->status }}
                </p>
            </div>

            @if($order->status === 'shipped' && $delivery)
                @if($delivery->carrier)
                    <p><strong>Transporteur :</strong> {{ $delivery->carrier }}</p>
                @endif

                @if($delivery->tracking_number)
                    <p><strong>Numéro de suivi :</strong> {{ $delivery->tracking_number }}</p>
                @endif
            @endif

            @if($order->status === 'delivered')
                <p>Votre commande a été marquée comme livrée. Nous vous remercions pour votre confiance.</p>
            @elseif($order->status === 'cancelled')
                <p>Votre commande a été annulée. Pour toute question, contactez notre service client.</p>
            @elseif($order->status === 'confirmed')
                <p>Votre commande a été confirmée et sera prise en charge par notre équipe.</p>
            @elseif($order->status === 'shipped')
                <p>Votre commande a été expédiée. Vous pouvez consulter les informations de suivi ci-dessus.</p>
            @endif

            <p style="margin-top:28px;">Merci de votre confiance,<br><strong>L'équipe HAIDARAELECTRO</strong></p>
        </div>

        <div style="background:#f4f6fb;padding:17px 25px;text-align:center;color:#78829a;font-size:12px;">
            Cet e-mail est envoyé automatiquement. Merci de ne pas y répondre.
        </div>
    </div>
</body>
</html>
