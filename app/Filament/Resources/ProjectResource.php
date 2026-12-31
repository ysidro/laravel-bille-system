<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProjectResource\Pages;
use App\Models\Project;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ProjectResource extends Resource
{
    protected static ?string $model = Project::class;
    protected static ?string $navigationIcon = 'heroicon-o-briefcase';
    protected static ?string $navigationLabel = 'Proyectos';
    protected static ?string $modelLabel = 'Proyecto';
    protected static ?string $pluralModelLabel = 'Proyectos';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make()->schema([
                Forms\Components\Select::make('client_id')
                    ->label('Cliente')
                    ->relationship('client', 'name')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->columnSpan(2),

                Forms\Components\TextInput::make('name')
                    ->label('Nombre del Proyecto')
                    ->required()
                    ->maxLength(255)
                    ->columnSpan(2),

                Forms\Components\Select::make('status')
                    ->label('Estado')
                    ->options(['active' => 'Activo', 'paused' => 'Pausado', 'completed' => 'Completado', 'cancelled' => 'Cancelado'])
                    ->default('active')
                    ->required(),

                Forms\Components\TextInput::make('budget')
                    ->label('Presupuesto')
                    ->numeric()
                    ->prefix('$'),

                Forms\Components\DatePicker::make('start_date')->label('Fecha Inicio'),
                Forms\Components\DatePicker::make('end_date')->label('Fecha Fin'),

                Forms\Components\Textarea::make('description')
                    ->label('Descripción')
                    ->rows(3)
                    ->columnSpan(2),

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
                Tables\Columns\TextColumn::make('client.name')->label('Cliente')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('name')->label('Proyecto')->searchable()->sortable(),
                Tables\Columns\BadgeColumn::make('status')
                    ->label('Estado')
                    ->formatStateUsing(fn (string $state) => match ($state) {
                        'active'    => 'Activo',
                        'paused'    => 'Pausado',
                        'completed' => 'Completado',
                        'cancelled' => 'Cancelado',
                    })
                    ->colors(['success' => 'active', 'warning' => 'paused', 'primary' => 'completed', 'danger' => 'cancelled']),
                Tables\Columns\TextColumn::make('budget')->label('Presupuesto')->money('USD'),
                Tables\Columns\TextColumn::make('start_date')->label('Inicio')->date('d/m/Y'),
                Tables\Columns\TextColumn::make('invoices_count')->counts('invoices')->label('Facturas'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Estado')
                    ->options(['active' => 'Activo', 'paused' => 'Pausado', 'completed' => 'Completado', 'cancelled' => 'Cancelado']),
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
            'index'  => Pages\ListProjects::route('/'),
            'create' => Pages\CreateProject::route('/create'),
            'edit'   => Pages\EditProject::route('/{record}/edit'),
        ];
    }
}
