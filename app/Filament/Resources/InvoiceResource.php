<?php

namespace App\Filament\Resources;

use App\Filament\Resources\InvoiceResource\Pages;
use App\Mail\InvoiceMail;
use App\Models\Invoice;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Mail;

class InvoiceResource extends Resource
{
    protected static ?string $model = Invoice::class;
    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationLabel = 'Facturas';
    protected static ?string $modelLabel = 'Factura';
    protected static ?string $pluralModelLabel = 'Facturas';
    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Información General')->schema([
                Forms\Components\TextInput::make('invoice_number')
                    ->label('No. Factura')
                    ->default(fn () => Invoice::generateInvoiceNumber())
                    ->disabled()
                    ->dehydrated()
                    ->required(),

                Forms\Components\Select::make('client_id')
                    ->label('Cliente')
                    ->relationship('client', 'name')
                    ->searchable()
                    ->preload()
                    ->live()
                    ->afterStateUpdated(function (Forms\Set $set, ?int $state) {
                        if ($state) {
                            $client = \App\Models\Client::find($state);
                            $set('currency', $client?->currency ?? 'DOP');
                            $set('tax_rate', $client?->tax_rate ?? 18.00);
                        }
                    })
                    ->required(),

                Forms\Components\Select::make('project_id')
                    ->label('Proyecto')
                    ->relationship('project', 'name')
                    ->searchable()
                    ->preload()
                    ->nullable(),

                Forms\Components\Select::make('status')
                    ->label('Estado')
                    ->options([
                        'draft'     => 'Borrador',
                        'sent'      => 'Enviada',
                        'paid'      => 'Pagada',
                        'overdue'   => 'Vencida',
                        'cancelled' => 'Cancelada',
                    ])
                    ->default('draft')
                    ->required(),

                Forms\Components\Select::make('billing_cycle')
                    ->label('Ciclo de Facturación')
                    ->options([
                        'one_time'  => 'Una vez',
                        'monthly'   => 'Mensual',
                        'quarterly' => 'Trimestral',
                        'yearly'    => 'Anual',
                    ])
                    ->default('one_time')
                    ->live()
                    ->required(),

                Forms\Components\Toggle::make('auto_send')
                    ->label('Envío automático')
                    ->helperText('Enviar factura automáticamente según el ciclo')
                    ->visible(fn (Forms\Get $get) => $get('billing_cycle') !== 'one_time'),
            ])->columns(2),

            Forms\Components\Section::make('Fechas y Moneda')->schema([
                Forms\Components\DatePicker::make('issue_date')
                    ->label('Fecha de Emisión')
                    ->default(now())
                    ->required(),

                Forms\Components\DatePicker::make('due_date')
                    ->label('Fecha de Vencimiento')
                    ->default(now()->addDays(30))
                    ->required(),

                Forms\Components\DatePicker::make('paid_at')
                    ->label('Fecha de Pago')
                    ->visible(fn (Forms\Get $get) => $get('status') === 'paid'),

                Forms\Components\Select::make('currency')
                    ->label('Moneda')
                    ->options(['DOP' => 'DOP - Peso Dominicano', 'USD' => 'USD - Dólar'])
                    ->default('DOP')
                    ->required(),
            ])->columns(2),

            Forms\Components\Section::make('Líneas de Factura')->schema([
                Forms\Components\Repeater::make('items')
                    ->label('')
                    ->relationship()
                    ->schema([
                        Forms\Components\TextInput::make('description')
                            ->label('Descripción')
                            ->required()
                            ->columnSpan(4),

                        Forms\Components\TextInput::make('quantity')
                            ->label('Cantidad')
                            ->numeric()
                            ->default(1)
                            ->minValue(0.01)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn ($state, Forms\Set $set, Forms\Get $get) =>
                                $set('subtotal', round(floatval($state) * floatval($get('unit_price')), 2))
                            )
                            ->required()
                            ->columnSpan(2),

                        Forms\Components\TextInput::make('unit_price')
                            ->label('Precio Unitario')
                            ->numeric()
                            ->minValue(0)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn ($state, Forms\Set $set, Forms\Get $get) =>
                                $set('subtotal', round(floatval($state) * floatval($get('quantity')), 2))
                            )
                            ->prefix('$')
                            ->required()
                            ->columnSpan(2),

                        Forms\Components\TextInput::make('subtotal')
                            ->label('Subtotal')
                            ->numeric()
                            ->prefix('$')
                            ->disabled()
                            ->dehydrated()
                            ->columnSpan(2),
                    ])
                    ->columns(10)
                    ->defaultItems(1)
                    ->reorderable()
                    ->reorderableWithButtons()
                    ->collapsible()
                    ->itemLabel(fn (array $state): ?string => $state['description'] ?? null),
            ]),

            Forms\Components\Section::make('Totales')->schema([
                Forms\Components\TextInput::make('tax_rate')
                    ->label('Tasa de Impuesto (%)')
                    ->numeric()
                    ->default(18)
                    ->suffix('%')
                    ->required(),

                Forms\Components\TextInput::make('discount')
                    ->label('Descuento ($)')
                    ->numeric()
                    ->default(0)
                    ->prefix('$'),

                Forms\Components\Placeholder::make('subtotal_preview')
                    ->label('Subtotal')
                    ->content(fn (Forms\Get $get) => '$' . number_format(
                        collect($get('items') ?? [])->sum(fn ($item) => floatval($item['subtotal'] ?? 0)),
                        2
                    )),

                Forms\Components\Toggle::make('apply_retention')
                    ->label('Aplicar retención ISR (10%)')
                    ->helperText('Retención del 10% aplicable en facturas sin comprobante fiscal')
                    ->default(false)
                    ->columnSpanFull(),
            ])->columns(3),

            Forms\Components\Section::make('Notas y Condiciones')->schema([
                Forms\Components\Textarea::make('notes')
                    ->label('Notas')
                    ->rows(3),

                Forms\Components\Textarea::make('terms')
                    ->label('Términos y Condiciones')
                    ->rows(3),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('invoice_number')
                    ->label('No. Factura')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('client.name')
                    ->label('Cliente')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('project.name')
                    ->label('Proyecto')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('status')
                    ->label('Estado')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => match ($state) {
                        'draft'     => 'Borrador',
                        'sent'      => 'Enviada',
                        'paid'      => 'Pagada',
                        'overdue'   => 'Vencida',
                        'cancelled' => 'Cancelada',
                        default     => $state,
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'draft'     => 'gray',
                        'sent'      => 'info',
                        'paid'      => 'success',
                        'overdue'   => 'danger',
                        'cancelled' => 'warning',
                        default     => 'gray',
                    }),

                Tables\Columns\TextColumn::make('total')
                    ->label('Total')
                    ->money(fn ($record) => $record->currency)
                    ->sortable(),

                Tables\Columns\TextColumn::make('issue_date')
                    ->label('Emisión')
                    ->date('d/m/Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('due_date')
                    ->label('Vencimiento')
                    ->date('d/m/Y')
                    ->sortable()
                    ->color(fn ($record) => $record->isOverdue() ? 'danger' : null),

                Tables\Columns\TextColumn::make('billing_cycle')
                    ->label('Ciclo')
                    ->formatStateUsing(fn (string $state) => match ($state) {
                        'monthly'   => 'Mensual',
                        'quarterly' => 'Trimestral',
                        'yearly'    => 'Anual',
                        default     => 'Una vez',
                    })
                    ->toggleable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Estado')
                    ->options([
                        'draft'     => 'Borrador',
                        'sent'      => 'Enviada',
                        'paid'      => 'Pagada',
                        'overdue'   => 'Vencida',
                        'cancelled' => 'Cancelada',
                    ]),
                Tables\Filters\SelectFilter::make('billing_cycle')
                    ->label('Ciclo')
                    ->options([
                        'one_time'  => 'Una vez',
                        'monthly'   => 'Mensual',
                        'quarterly' => 'Trimestral',
                        'yearly'    => 'Anual',
                    ]),
                Tables\Filters\TrashedFilter::make(),
            ])
            ->actions([
                Tables\Actions\Action::make('pdf')
                    ->label('PDF')
                    ->icon('heroicon-o-document-arrow-down')
                    ->url(fn (Invoice $record) => route('invoices.pdf', $record))
                    ->openUrlInNewTab()
                    ->color('success'),

                Tables\Actions\Action::make('send_email')
                    ->label('Enviar')
                    ->icon('heroicon-o-envelope')
                    ->color('info')
                    ->requiresConfirmation()
                    ->modalHeading('Enviar factura por email')
                    ->modalDescription(fn (Invoice $record) => "Se enviará la factura {$record->invoice_number} al correo {$record->client->email}.")
                    ->modalSubmitActionLabel('Enviar')
                    ->visible(fn (Invoice $record) => ! in_array($record->status, ['cancelled']) && $record->client->email)
                    ->action(function (Invoice $record) {
                        Mail::to($record->client->email)->send(new InvoiceMail($record));

                        if ($record->status === 'draft') {
                            $record->update(['status' => 'sent']);
                        }

                        Notification::make()
                            ->title('Factura enviada')
                            ->body("Email enviado a {$record->client->email}")
                            ->success()
                            ->send();
                    }),

                Tables\Actions\Action::make('mark_paid')
                    ->label('Marcar Pagada')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (Invoice $record) => ! in_array($record->status, ['paid', 'cancelled']))
                    ->action(fn (Invoice $record) => $record->markAsPaid()),

                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListInvoices::route('/'),
            'create' => Pages\CreateInvoice::route('/create'),
            'edit'   => Pages\EditInvoice::route('/{record}/edit'),
        ];
    }
}
