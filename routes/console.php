<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Marcar facturas vencidas diariamente a las 8am
Schedule::command('invoices:mark-overdue')->dailyAt('08:00');

// Verificar y enviar facturas programadas diariamente a las 9am
Schedule::command('invoices:send-scheduled')->dailyAt('09:00');
