<?php

namespace App\Mail;

use App\Models\CompanySetting;
use App\Models\Invoice;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Storage;

class InvoiceMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public readonly Invoice $invoice) {}

    public function envelope(): Envelope
    {
        $company = CompanySetting::current();
        App::setLocale($company->locale ?? 'es');

        return new Envelope(
            subject: __('invoice.email_subject') . " {$this->invoice->invoice_number} - {$this->invoice->due_date->format('d/m/Y')}",
        );
    }

    public function content(): Content
    {
        $company = CompanySetting::current();
        App::setLocale($company->locale ?? 'es');

        $logoUrl = ($company->logo && Storage::disk('public')->exists($company->logo))
            ? Storage::disk('public')->url($company->logo)
            : null;

        return new Content(
            view: 'emails.invoice',
            with: compact('company', 'logoUrl'),
        );
    }

    public function attachments(): array
    {
        $company    = CompanySetting::current();
        $logoBase64 = null;

        if ($company->logo && Storage::disk('public')->exists($company->logo)) {
            $data       = Storage::disk('public')->get($company->logo);
            $mime       = Storage::disk('public')->mimeType($company->logo);
            $logoBase64 = 'data:' . $mime . ';base64,' . base64_encode($data);
        }

        $pdf = Pdf::loadView('invoices.pdf', [
            'invoice'     => $this->invoice->load(['client', 'project', 'items']),
            'company'     => $company,
            'logoBase64'  => $logoBase64,
        ])->setPaper('a4', 'portrait')->output();

        return [
            Attachment::fromData(
                fn () => $pdf,
                "Factura-{$this->invoice->invoice_number}.pdf"
            )->withMime('application/pdf'),
        ];
    }
}
