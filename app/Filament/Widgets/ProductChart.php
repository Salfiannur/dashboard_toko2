<?php

namespace App\Filament\Widgets;

use App\Models\Product;
use App\Models\Category;
use Filament\Widgets\ChartWidget;

class ProductChart extends ChartWidget
{
    protected ?string $heading = 'Status Stock Produk';

    protected function getData(): array
    {
        $lowStock = \App\Models\Product::where('stock', '<=', 10)->count();
        $outStock = \App\Models\Product::where('stock', 0)->count();
        $inStock = \App\Models\Product::where('stock', '>', 10)->count();
        
        return [
            'datasets' => [
                [
                    'data' => [$inStock, $lowStock, $outStock],
                'backgroundColor' => [
                    '#22c55e', 
                    '#f59e0b', 
                    '#ef4444', 
                    ],
                ],
            ],
            'labels' => [
            'Stok Aman',
            'Hampir Habis',
            'Habis',
        ],
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
