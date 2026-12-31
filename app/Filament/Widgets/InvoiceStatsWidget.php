<?php

namespace App\Filament\Widgets;

use App\Models\Invoice;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class InvoiceStatsWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $totalCollected = Invoice::where('status', 'paid')->sum('total');
        $totalPending   = Invoice::whereIn('status', ['sent', 'overdue'])->sum('total');
        $totalOverdue   = Invoice::where('status', 'overdue')->sum('total');
        $totalDraft     = Invoice::where('status', 'draft')->count();

        return [
            Stat::make('Total Cobrado', '$' . number_format($totalCollected, 2))
                ->description('Facturas pagadas')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success')
                ->chart(
                    Invoice::selectRaw("COALESCE(SUM(total), 0) as total, DATE_FORMAT(paid_at, '%Y-%m') as month")
                        ->where('status', 'paid')
                        ->where('paid_at', '>=', now()->subMonths(6)->startOfMonth())
                        ->groupByRaw("DATE_FORMAT(paid_at, '%Y-%m')")
                        ->orderByRaw("DATE_FORMAT(paid_at, '%Y-%m')")
                        ->pluck('total')
                        ->toArray()
                ),

            Stat::make('Pendiente de Cobro', '$' . number_format($totalPending, 2))
                ->description('Facturas enviadas y vencidas')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),

            Stat::make('Facturas Vencidas', '$' . number_format($totalOverdue, 2))
                ->description(Invoice::where('status', 'overdue')->count() . ' facturas vencidas')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color('danger'),

            Stat::make('Borradores', $totalDraft)
                ->description('Facturas sin enviar')
                ->descriptionIcon('heroicon-m-document')
                ->color('gray'),
        ];
    }
}
