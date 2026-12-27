<?php

namespace App\Mail;

use App\DataTransferObjects\Products\ProductData;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ProductCreatedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public ProductData $data) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Producto nuevo en el catálogo');
    }

    public function content(): Content
    {
        return new Content(
            htmlString: "Producto: {$this->data->name}. "
                ."Precio: {$this->data->formattedPrice()}. "
                ."Estado: {$this->data->status->label()}.",
        );
    }
}
