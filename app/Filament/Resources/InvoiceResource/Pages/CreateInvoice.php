<?php

namespace App\Filament\Resources\InvoiceResource\Pages;

use App\Filament\Resources\InvoiceResource;
use Filament\Resources\Pages\CreateRecord;

class CreateInvoice extends CreateRecord
{
    protected static string $resource = InvoiceResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Recalculate totals from items before saving
        $items    = $data['items'] ?? [];
        $subtotal = collect($items)->sum(fn ($item) => floatval($item['subtotal'] ?? 0));
        $taxRate  = floatval($data['tax_rate'] ?? 18);
        $discount = floatval($data['discount'] ?? 0);

        $data['subtotal']   = $subtotal;
        $data['tax_amount'] = round($subtotal * ($taxRate / 100), 2);
        $data['total']      = round($subtotal - $discount + $data['tax_amount'], 2);

        return $data;
    }
}
