<?php

namespace App\Console\Commands;

use App\Models\Invoice;
use Illuminate\Console\Command;

class MarkOverdueInvoices extends Command
{
    protected $signature   = 'invoices:mark-overdue';
    protected $description = 'Marcar como vencidas las facturas cuya fecha de vencimiento ha pasado';

    public function handle(): int
    {
        $count = Invoice::query()
            ->whereIn('status', ['sent'])
            ->where('due_date', '<', now()->toDateString())
            ->update(['status' => 'overdue']);

        $this->info("$count facturas marcadas como vencidas.");

        return self::SUCCESS;
    }
}
