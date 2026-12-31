<?php

namespace App\Filament\Pages;

use App\Models\CompanySetting;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class ManageCompanySettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-building-office';
    protected static ?string $navigationLabel = 'Mi Empresa';
    protected static ?string $title = 'Datos de la Empresa';
    protected static ?string $navigationGroup = 'Configuración';
    protected static ?int $navigationSort = 10;

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill(CompanySetting::current()->toArray());
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Identidad Visual')
                    ->description('Logo y color principal de tus facturas PDF.')
                    ->columns(2)
                    ->schema([
                        FileUpload::make('logo')
                            ->label('Logo de la empresa')
                            ->image()
                            ->disk('public')
                            ->directory('company')
                            ->imagePreviewHeight('80')
                            ->acceptedFileTypes(['image/png', 'image/jpeg', 'image/svg+xml'])
                            ->helperText('PNG o JPG recomendado. Se mostrará en el encabezado de las facturas.')
                            ->columnSpanFull(),

                        ColorPicker::make('primary_color')
                            ->label('Color principal')
                            ->helperText('Color usado en encabezados, tabla y totales del PDF.')
                            ->default('#0f3460'),

                        \Filament\Forms\Components\Select::make('locale')
                            ->label('Idioma de facturas y emails')
                            ->options([
                                'es' => 'Español',
                                'en' => 'English',
                            ])
                            ->default('es')
                            ->required(),
                    ]),

                Section::make('Información de la Empresa')
                    ->description('Estos datos aparecen en el encabezado de tus facturas PDF.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label('Nombre de la empresa')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),

                        TextInput::make('tagline')
                            ->label('Descripción / Slogan')
                            ->maxLength(255)
                            ->columnSpanFull(),

                        TextInput::make('email')
                            ->label('Correo electrónico')
                            ->email()
                            ->maxLength(255),

                        TextInput::make('phone')
                            ->label('Teléfono')
                            ->tel()
                            ->maxLength(50),

                        TextInput::make('website')
                            ->label('Sitio web')
                            ->url()
                            ->maxLength(255),

                        TextInput::make('rnc')
                            ->label('RNC / Tax ID')
                            ->maxLength(50),
                    ]),

                Section::make('Dirección')
                    ->columns(2)
                    ->schema([
                        TextInput::make('address')
                            ->label('Dirección')
                            ->maxLength(255)
                            ->columnSpanFull(),

                        TextInput::make('city')
                            ->label('Ciudad')
                            ->maxLength(100),

                        TextInput::make('country')
                            ->label('País')
                            ->maxLength(100),
                    ]),

                Section::make('Pie de Factura')
                    ->schema([
                        Textarea::make('invoice_footer')
                            ->label('Texto del pie de página')
                            ->placeholder('Ej: Gracias por su preferencia. Pagos a 30 días.')
                            ->rows(3),
                    ]),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $settings = CompanySetting::current();
        $settings->update($this->form->getState());

        Notification::make()
            ->title('Configuración guardada')
            ->success()
            ->send();
    }

    protected function getFormActions(): array
    {
        return [];
    }

    protected static string $view = 'filament.pages.manage-company-settings';
}
