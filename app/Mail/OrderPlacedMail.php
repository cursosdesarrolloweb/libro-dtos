<?php

namespace App\Mail;

use App\Models\Order;
use App\Support\Money;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderPlacedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Order $order) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Hemos recibido tu pedido');
    }

    public function content(): Content
    {
        return new Content(htmlString: 'Hemos recibido tu pedido '.$this->order->id.'. El total es de '.Money::format($this->order->total).'.');
    }
}
