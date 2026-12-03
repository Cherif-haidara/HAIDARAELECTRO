<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderStatusChanged extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Order $order,
        public string $previousStatus
    ) {}

    public function envelope(): Envelope
    {
        $labels = [
            'confirmed' => 'confirmée',
            'shipped' => 'expédiée',
            'delivered' => 'livrée',
            'cancelled' => 'annulée',
        ];

        $status = $labels[$this->order->status] ?? $this->order->status;

        return new Envelope(
            subject: 'Mise à jour de votre commande '
                . $this->order->order_number
                . ' — '
                . ucfirst($status)
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.orders.status-changed'
        );
    }
}
