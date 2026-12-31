<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ExpenseResource\Pages;
use App\Models\Expense;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ExpenseResource extends Resource
{
    protected static ?string $model = Expense::class;
    protected static ?string $navigationIcon = 'heroicon-o-credit-card';
    protected static ?string $navigationLabel = 'Gastos / Recursos';
    protected static ?string $modelLabel = 'Gasto';
    protected static ?string $pluralModelLabel = 'Gastos y Recursos';
    protected static ?string $navigationGroup = 'Contabilidad';
    protected static ?int $navigationSort = 5;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make()->schema([
                Forms\Components\TextInput::make('name')
                    ->label('Nombre del Recurso / Servicio')
                    ->required()
                    ->columnSpan(2),

                Forms\Components\Select::make('category')
                    ->label('Categoría')
                    ->options([
                        'hosting'  => 'Hosting',
                        'domain'   => 'Dominio',
                        'software' => 'Software',
                        'tool'     => 'Herramienta',
                        'service'  => 'Servicio',
                        'resource' => 'Recurso Humano',
                        'other'    => 'Otro',
                    ])
                    ->required(),

                Forms\Components\Select::make('project_id')
                    ->label('Proyecto (opcional)')
                    ->relationship('project', 'name')
                    ->searchable()
                    ->preload()
                    ->nullable(),

                Forms\Components\TextInput::make('provider')
                    ->label('Proveedor')
                    ->maxLength(255),

                Forms\Components\TextInput::make('amount')
                    ->label('Monto')
                    ->numeric()
                    ->prefix('$')
                    ->required(),

                Forms\Components\Select::make('currency')
                    ->label('Moneda')
                    ->options(['USD' => 'USD', 'DOP' => 'DOP'])
                    ->default('USD')
                    ->required(),

                Forms\Components\Select::make('billing_cycle')
                    ->label('Ciclo de Pago')
                    ->options([
                        'one_time'  => 'Una vez',
                        'monthly'   => 'Mensual',
                        'quarterly' => 'Trimestral',
                        'yearly'    => 'Anual',
                    ])
                    ->default('monthly')
                    ->required(),

                Forms\Components\DatePicker::make('billing_date')
                    ->label('Fecha de Cobro')
                    ->required(),

                Forms\Components\DatePicker::make('next_billing_date')
                    ->label('Próximo Cobro'),

                Forms\Components\Toggle::make('is_active')
                    ->label('Activo')
                    ->default(true),

                Forms\Components\Textarea::make('notes')
                    ->label('Notas')
                    ->rows(3)
                    ->columnSpan(2),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('Recurso')->searchable()->sortable(),
                Tables\Columns\BadgeColumn::make('category')
                    ->label('Categoría')
                    ->formatStateUsing(fn (string $state) => match ($state) {
                        'hosting'  => 'Hosting',
                        'domain'   => 'Dominio',
                        'software' => 'Software',
                        'tool'     => 'Herramienta',
                        'service'  => 'Servicio',
                        'resource' => 'Recurso Humano',
                        default    => 'Otro',
                    }),
                Tables\Columns\TextColumn::make('provider')->label('Proveedor'),
                Tables\Columns\TextColumn::make('amount')
                    ->label('Monto')
                    ->money(fn ($record) => $record->currency)
                    ->sortable(),
                Tables\Columns\BadgeColumn::make('billing_cycle')
                    ->label('Ciclo')
                    ->formatStateUsing(fn (string $state) => match ($state) {
                        'monthly'   => 'Mensual',
                        'quarterly' => 'Trimestral',
                        'yearly'    => 'Anual',
                        default     => 'Una vez',
                    }),
                Tables\Columns\TextColumn::make('next_billing_date')->label('Próximo Cobro')->date('d/m/Y')->sortable(),
                Tables\Columns\IconColumn::make('is_active')->label('Activo')->boolean(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('category')->label('Categoría')
                    ->options(['hosting' => 'Hosting', 'domain' => 'Dominio', 'software' => 'Software', 'tool' => 'Herramienta']),
                Tables\Filters\TernaryFilter::make('is_active')->label('Activos'),
                Tables\Filters\TrashedFilter::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListExpenses::route('/'),
            'create' => Pages\CreateExpense::route('/create'),
            'edit'   => Pages\EditExpense::route('/{record}/edit'),
        ];
    }
}
