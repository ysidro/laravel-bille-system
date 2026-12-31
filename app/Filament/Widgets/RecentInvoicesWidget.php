<?php

namespace App\Filament\Widgets;

use App\Models\Invoice;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class RecentInvoicesWidget extends BaseWidget
{
    protected static ?int $sort = 3;
    protected int|string|array $columnSpan = 'full';
    protected static ?string $heading = 'Facturas Recientes';

    public function table(Table $table): Table
    {
        return $table
            ->query(Invoice::query()->with(['client'])->latest()->limit(10))
            ->columns([
                Tables\Columns\TextColumn::make('invoice_number')->label('No. Factura'),
                Tables\Columns\TextColumn::make('client.name')->label('Cliente'),
                Tables\Columns\BadgeColumn::make('status')
                    ->label('Estado')
                    ->formatStateUsing(fn (string $state) => match ($state) {
                        'draft'     => 'Borrador',
                        'sent'      => 'Enviada',
                        'paid'      => 'Pagada',
                        'overdue'   => 'Vencida',
                        'cancelled' => 'Cancelada',
                    })
                    ->colors([
                        'gray'    => 'draft',
                        'info'    => 'sent',
                        'success' => 'paid',
                        'danger'  => 'overdue',
                        'warning' => 'cancelled',
                    ]),
                Tables\Columns\TextColumn::make('total')
                    ->label('Total')
                    ->money(fn ($record) => $record->currency),
                Tables\Columns\TextColumn::make('due_date')
                    ->label('Vencimiento')
                    ->date('d/m/Y')
                    ->color(fn ($record) => $record->isOverdue() ? 'danger' : null),
            ])
            ->actions([
                Tables\Actions\Action::make('pdf')
                    ->icon('heroicon-o-document-arrow-down')
                    ->url(fn (Invoice $record) => route('invoices.pdf', $record))
                    ->openUrlInNewTab(),
            ]);
    }
}
