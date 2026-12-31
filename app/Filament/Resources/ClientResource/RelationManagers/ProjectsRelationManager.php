<?php

namespace App\Filament\Resources\ClientResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class ProjectsRelationManager extends RelationManager
{
    protected static string $relationship = 'projects';
    protected static ?string $title = 'Proyectos';

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')->label('Nombre')->required()->columnSpan(2),
            Forms\Components\Select::make('status')
                ->label('Estado')
                ->options(['active' => 'Activo', 'paused' => 'Pausado', 'completed' => 'Completado', 'cancelled' => 'Cancelado'])
                ->default('active')->required(),
            Forms\Components\TextInput::make('budget')->label('Presupuesto')->numeric()->prefix('$'),
            Forms\Components\DatePicker::make('start_date')->label('Inicio'),
            Forms\Components\DatePicker::make('end_date')->label('Fin'),
            Forms\Components\Textarea::make('description')->label('Descripción')->columnSpan(2),
        ])->columns(2);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('Proyecto')->searchable(),
                Tables\Columns\BadgeColumn::make('status')
                    ->label('Estado')
                    ->colors(['success' => 'active', 'warning' => 'paused', 'primary' => 'completed', 'danger' => 'cancelled']),
                Tables\Columns\TextColumn::make('budget')->label('Presupuesto')->money('USD'),
                Tables\Columns\TextColumn::make('start_date')->label('Inicio')->date('d/m/Y'),
            ])
            ->headerActions([Tables\Actions\CreateAction::make()])
            ->actions([Tables\Actions\EditAction::make(), Tables\Actions\DeleteAction::make()])
            ->bulkActions([Tables\Actions\BulkActionGroup::make([Tables\Actions\DeleteBulkAction::make()])]);
    }
}
