<?php

namespace App\Mail;

use App\Models\Order;
use App\Services\PdfInvoiceService;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderConfirmationToCustomer extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Order $order
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Подтверждение заказа #' . $this->order->number,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.order-confirmation-customer',
        );
    }

    public function attachments(): array
    {
        $path = storage_path('app/invoices/' . $this->order->id . '_' . $this->order->number . '.pdf');
        if (!file_exists($path)) {
            app(PdfInvoiceService::class)->generate($this->order);
            $path = storage_path('app/invoices/' . $this->order->id . '_' . $this->order->number . '.pdf');
        }
        return [
            Attachment::fromPath($path)->as('invoice-' . $this->order->number . '.pdf'),
        ];
    }
}
