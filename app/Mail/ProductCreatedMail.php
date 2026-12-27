<?php

namespace App\Mail;

use App\Enums\ProductStatus;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ProductCreatedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public array $data) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Producto nuevo en el catálogo');
    }

    public function content(): Content
    {
        $status = ProductStatus::from(
            $this->data['status'] ?? 'published'
        );

        return new Content(htmlString: "Producto: {$this->data['name']}. "
            ."Estado: {$status->label()}.");
    }
}
