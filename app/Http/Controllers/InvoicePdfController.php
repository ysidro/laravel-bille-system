<?php

namespace App\Http\Controllers;

use App\Models\CompanySetting;
use App\Models\Invoice;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Storage;

class InvoicePdfController extends Controller
{
    public function download(Invoice $invoice): Response
    {
        $invoice->load(['client', 'project', 'items']);
        $company    = CompanySetting::current();
        $logoBase64 = $this->getLogoBase64($company);

        App::setLocale($company->locale ?? 'es');

        $pdf = Pdf::loadView('invoices.pdf', compact('invoice', 'company', 'logoBase64'))
            ->setPaper('a4', 'portrait')
            ->setOptions([
                'defaultFont'          => 'DejaVu Sans',
                'isRemoteEnabled'      => false,
                'isHtml5ParserEnabled' => true,
                'dpi'                  => 150,
            ]);

        return $pdf->download(sprintf('Factura-%s.pdf', $invoice->invoice_number));
    }

    public function preview(Invoice $invoice): Response
    {
        $invoice->load(['client', 'project', 'items']);
        $company    = CompanySetting::current();
        $logoBase64 = $this->getLogoBase64($company);

        App::setLocale($company->locale ?? 'es');

        $pdf = Pdf::loadView('invoices.pdf', compact('invoice', 'company', 'logoBase64'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream(sprintf('Factura-%s.pdf', $invoice->invoice_number));
    }

    private function getLogoBase64(CompanySetting $company): ?string
    {
        if (! $company->logo) {
            return null;
        }

        if (! Storage::disk('public')->exists($company->logo)) {
            return null;
        }

        $data     = Storage::disk('public')->get($company->logo);
        $mime     = Storage::disk('public')->mimeType($company->logo);

        return 'data:' . $mime . ';base64,' . base64_encode($data);
    }
}
