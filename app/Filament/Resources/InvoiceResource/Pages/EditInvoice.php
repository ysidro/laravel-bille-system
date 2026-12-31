<?php

namespace App\Filament\Resources\InvoiceResource\Pages;

use App\Filament\Resources\InvoiceResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditInvoice extends EditRecord
{
    protected static string $resource = InvoiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('pdf')
                ->label('Descargar PDF')
                ->icon('heroicon-o-document-arrow-down')
                ->url(fn () => route('invoices.pdf', $this->record))
                ->openUrlInNewTab()
                ->color('success'),
            Actions\DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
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
