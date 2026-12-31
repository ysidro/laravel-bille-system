<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class CompanySetting extends Model
{
    protected $fillable = [
        'name',
        'logo',
        'tagline',
        'address',
        'city',
        'country',
        'phone',
        'email',
        'website',
        'rnc',
        'invoice_footer',
        'primary_color',
        'locale',
    ];

    public static function current(): self
    {
        return static::firstOrCreate(['id' => 1], [
            'name'    => 'Tu Empresa',
            'tagline' => 'Desarrollo Web & Soluciones Digitales',
            'address' => 'Santo Domingo, Rep. Dominicana',
            'email'   => 'info@tuempresa.com',
            'phone'   => '+1 (809) 000-0000',
            'country' => 'República Dominicana',
        ]);
    }
}
