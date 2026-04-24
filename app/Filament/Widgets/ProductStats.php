<?php

namespace App\Filament\Widgets;

use App\Models\Product;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ProductStats extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Produk', Product::count())
                ->description('Semua Produk')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->icon('heroicon-o-cube')
                ->color('primary'),

            Stat::make('Stock Habis', Product::where('stock', 0)->count())
                ->description('Produk Kosong')
                ->icon('heroicon-o-x-circle')
                ->color('danger'),

            Stat::make('Total Stok', Product::sum('stock'))
                ->description('Total semua stock')
                ->icon('heroicon-o-archive-box')
                ->color('success')
        ];
    }
}
