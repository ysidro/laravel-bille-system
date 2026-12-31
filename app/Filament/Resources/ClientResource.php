<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ClientResource\Pages;
use App\Models\Client;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ClientResource extends Resource
{
    protected static ?string $model = Client::class;
    protected static ?string $navigationIcon = 'heroicon-o-users';
    protected static ?string $navigationLabel = 'Clientes';
    protected static ?string $modelLabel = 'Cliente';
    protected static ?string $pluralModelLabel = 'Clientes';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Información del Cliente')->schema([
                Forms\Components\TextInput::make('name')
                    ->label('Nombre / Empresa')
                    ->required()
                    ->maxLength(255)
                    ->columnSpan(2),

                Forms\Components\Select::make('country')
                    ->label('País')
                    ->options(['DO' => 'Rep. Dominicana', 'US' => 'Estados Unidos', 'ES' => 'España', 'MX' => 'México'])
                    ->default('DO')
                    ->live()
                    ->afterStateUpdated(function (Forms\Set $set, ?string $state) {
                        $set('currency', $state === 'US' ? 'USD' : 'DOP');
                        $set('tax_type', $state === 'DO' ? 'ITBIS' : ($state === 'US' ? 'TAX' : 'IVA'));
                        $set('tax_rate', $state === 'DO' ? 18 : ($state === 'US' ? 8.5 : 21));
                    })
                    ->required(),

                Forms\Components\Select::make('currency')
                    ->label('Moneda')
                    ->options(['DOP' => 'DOP - Peso Dominicano', 'USD' => 'USD - Dólar', 'EUR' => 'EUR - Euro'])
                    ->default('DOP')
                    ->required(),
            ])->columns(2),

            Forms\Components\Section::make('Información Fiscal')->schema([
                Forms\Components\Select::make('tax_type')
                    ->label('Tipo de Impuesto')
                    ->options(['ITBIS' => 'ITBIS (RD)', 'IVA' => 'IVA', 'TAX' => 'Sales Tax (USA)'])
                    ->default('ITBIS')
                    ->required(),

                Forms\Components\TextInput::make('tax_id')
                    ->label('RNC / Tax ID / NIT')
                    ->maxLength(50),

                Forms\Components\TextInput::make('tax_rate')
                    ->label('Tasa de Impuesto (%)')
                    ->numeric()
                    ->default(18.00)
                    ->suffix('%')
                    ->required(),
            ])->columns(3),

            Forms\Components\Section::make('Contacto y Dirección')->schema([
                Forms\Components\TextInput::make('email')
                    ->label('Correo Electrónico')
                    ->email()
                    ->required()
                    ->maxLength(255),

                Forms\Components\TextInput::make('phone')
                    ->label('Teléfono')
                    ->tel()
                    ->maxLength(50),

                Forms\Components\TextInput::make('address')
                    ->label('Dirección')
                    ->maxLength(255)
                    ->columnSpan(2),

                Forms\Components\TextInput::make('city')
                    ->label('Ciudad')
                    ->maxLength(100),

                Forms\Components\Textarea::make('notes')
                    ->label('Notas')
                    ->columnSpan(2),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Nombre')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('email')
                    ->label('Email')
                    ->searchable(),

                Tables\Columns\TextColumn::make('tax_id')
                    ->label('RNC / Tax ID')
                    ->searchable(),

                Tables\Columns\TextColumn::make('country')
                    ->label('País')
                    ->badge()
                    ->color(fn (string $state) => $state === 'DO' ? 'success' : 'info'),

                Tables\Columns\TextColumn::make('currency')
                    ->label('Moneda')
                    ->badge(),

                Tables\Columns\TextColumn::make('invoices_count')
                    ->label('Facturas')
                    ->counts('invoices')
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Creado')
                    ->dateTime('d/m/Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('country')
                    ->label('País')
                    ->options(['DO' => 'Rep. Dominicana', 'US' => 'Estados Unidos']),
                Tables\Filters\TrashedFilter::make(),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\RestoreBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            ClientResource\RelationManagers\ProjectsRelationManager::class,
            ClientResource\RelationManagers\InvoicesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListClients::route('/'),
            'create' => Pages\CreateClient::route('/create'),
            'view'   => Pages\ViewClient::route('/{record}'),
            'edit'   => Pages\EditClient::route('/{record}/edit'),
        ];
    }
}
