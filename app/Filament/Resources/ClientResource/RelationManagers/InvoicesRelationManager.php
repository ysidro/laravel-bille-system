<?php

namespace App\Filament\Resources\ClientResource\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class InvoicesRelationManager extends RelationManager
{
    protected static string $relationship = 'invoices';
    protected static ?string $title = 'Facturas';

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('invoice_number')->label('No. Factura')->searchable(),
                Tables\Columns\BadgeColumn::make('status')
                    ->label('Estado')
                    ->colors([
                        'gray'    => 'draft',
                        'info'    => 'sent',
                        'success' => 'paid',
                        'danger'  => 'overdue',
                        'warning' => 'cancelled',
                    ]),
                Tables\Columns\TextColumn::make('total')->label('Total')->money(fn ($record) => $record->currency),
                Tables\Columns\TextColumn::make('due_date')->label('Vence')->date('d/m/Y'),
            ])
            ->actions([
                Tables\Actions\Action::make('pdf')
                    ->label('PDF')
                    ->icon('heroicon-o-document-arrow-down')
                    ->url(fn ($record) => route('invoices.pdf', $record))
                    ->openUrlInNewTab(),
            ]);
    }
}
