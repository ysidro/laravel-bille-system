<?php

namespace App\Filament\Resources\InvoiceResource\Pages;

use App\Filament\Resources\InvoiceResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Resources\Components\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListInvoices extends ListRecords
{
    protected static string $resource = InvoiceResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\CreateAction::make()];
    }

    public function getTabs(): array
    {
        return [
            'all'       => Tab::make('Todas'),
            'draft'     => Tab::make('Borrador')->modifyQueryUsing(fn (Builder $q) => $q->where('status', 'draft')),
            'sent'      => Tab::make('Enviadas')->modifyQueryUsing(fn (Builder $q) => $q->where('status', 'sent')),
            'overdue'   => Tab::make('Vencidas')->modifyQueryUsing(fn (Builder $q) => $q->where('status', 'overdue')),
            'paid'      => Tab::make('Pagadas')->modifyQueryUsing(fn (Builder $q) => $q->where('status', 'paid')),
        ];
    }
}
