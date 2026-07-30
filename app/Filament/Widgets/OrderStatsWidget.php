<?php

namespace App\Filament\Widgets;

use App\Enums\OrderStatus;
use App\Models\Order;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Carbon;

class OrderStatsWidget extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $ordersToday = Order::whereDate('created_at', today())->count();

        $needsAttention = Order::where('status', OrderStatus::Diproses)->count();

        $revenueThisMonth = Order::whereBetween('created_at', [
            now()->startOfMonth(),
            now()->endOfMonth(),
        ])
            ->where('status', '!=', OrderStatus::Dibatalkan)
            ->sum('total_price');

        return [
            Stat::make('Pesanan Hari Ini', $ordersToday)
                ->description(Carbon::today()->locale('id')->translatedFormat('d F Y'))
                ->icon(Heroicon::OutlinedShoppingBag)
                ->color('info'),

            Stat::make('Perlu Diproses', $needsAttention)
                ->description('Pesanan menunggu diproses admin')
                ->icon(Heroicon::OutlinedExclamationTriangle)
                ->color($needsAttention > 0 ? 'warning' : 'success'),

            Stat::make('Pendapatan Bulan Ini', 'Rp'.number_format((float) $revenueThisMonth, 0, ',', '.'))
                ->description(Carbon::now()->locale('id')->translatedFormat('F Y'))
                ->icon(Heroicon::OutlinedBanknotes)
                ->color('success'),
        ];
    }
}
