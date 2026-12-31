<?php

namespace App\Filament\Widgets;

use App\Models\Expense;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ExpenseStatsWidget extends BaseWidget
{
    protected static ?int $sort = 2;

    protected function getStats(): array
    {
        $monthlyExpenses = Expense::where('is_active', true)->where('billing_cycle', 'monthly')->sum('amount');
        $yearlyExpenses  = Expense::where('is_active', true)->where('billing_cycle', 'yearly')->sum('amount');
        $totalMonthly    = $monthlyExpenses + ($yearlyExpenses / 12);

        return [
            Stat::make('Gastos Mensuales', '$' . number_format($monthlyExpenses, 2) . ' USD')
                ->description('Recursos y servicios recurrentes mensuales')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('info'),

            Stat::make('Costo Mensual Total', '$' . number_format($totalMonthly, 2) . ' USD')
                ->description('Incluyendo prorrateo anual')
                ->descriptionIcon('heroicon-m-calculator')
                ->color('warning'),

            Stat::make('Proveedores Activos', Expense::where('is_active', true)->count())
                ->description('Servicios y recursos activos')
                ->descriptionIcon('heroicon-m-server')
                ->color('gray'),
        ];
    }
}
