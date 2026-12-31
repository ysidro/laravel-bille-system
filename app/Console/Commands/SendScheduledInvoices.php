<?php

namespace App\Console\Commands;

use App\Mail\InvoiceMail;
use App\Models\Invoice;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendScheduledInvoices extends Command
{
    protected $signature   = 'invoices:send-scheduled';
    protected $description = 'Enviar facturas programadas cuya fecha de envío ha llegado';

    public function handle(): int
    {
        $invoices = Invoice::query()
            ->where('auto_send', true)
            ->where('status', '!=', 'cancelled')
            ->whereNotNull('next_send_at')
            ->where('next_send_at', '<=', now())
            ->with(['client', 'items'])
            ->get();

        if ($invoices->isEmpty()) {
            $this->info('No hay facturas programadas para enviar.');
            return self::SUCCESS;
        }

        foreach ($invoices as $invoice) {
            try {
                // Create a new invoice clone for the next cycle
                $newInvoice = $invoice->replicate();
                $newInvoice->invoice_number = Invoice::generateInvoiceNumber();
                $newInvoice->issue_date     = now();
                $newInvoice->due_date       = now()->addDays(30);
                $newInvoice->status         = 'sent';
                $newInvoice->paid_at        = null;
                // Only the original invoice drives the recurrence; a copy that
                // also recurred would double the invoices every cycle.
                $newInvoice->auto_send      = false;
                $newInvoice->next_send_at   = null;
                $newInvoice->save();

                // Clone items
                foreach ($invoice->items as $item) {
                    $newItem = $item->replicate();
                    $newItem->invoice_id = $newInvoice->id;
                    $newItem->save();
                }

                $newInvoice->recalculate();

                // Update the original invoice's next send date
                $invoice->update(['next_send_at' => $invoice->computeNextSendDate()]);

                // Send email
                Mail::to($invoice->client->email)->send(new InvoiceMail($newInvoice));

                $this->info("Factura {$newInvoice->invoice_number} enviada a {$invoice->client->email}");

            } catch (\Exception $e) {
                $this->error("Error procesando factura {$invoice->invoice_number}: {$e->getMessage()}");
            }
        }

        $this->info("Proceso completado. {$invoices->count()} facturas procesadas.");

        return self::SUCCESS;
    }
}
