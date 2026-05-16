<?php

namespace App\Mail;

use App\Models\Invoice;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InvoiceConfirmedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly Invoice $invoice,
        public readonly string  $paymentMethod,
        public readonly ?string $qrUrl = null,
    ) {}

    public function envelope(): Envelope
    {
        $invoiceCode = str_pad($this->invoice->id, 6, '0', STR_PAD_LEFT);

        return new Envelope(
            subject: "🎟️ Xác nhận đặt vé #{$invoiceCode} — Lycoria",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.invoice-confirmed',
        );
    }
}