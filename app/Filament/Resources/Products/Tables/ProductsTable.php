<?php

namespace App\Filament\Resources\Products\Tables;

use Faker\Core\Color;
use Faker\Provider\Image;
use Filament\Tables\Filters\QueryBuilder;
use GuzzleHttp\Psr7\Query;
use Illuminate\Database\Eloquent\Builder;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\TextInput;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')
                    ->disk('public')
                    ->circular()
                    ->imageSize(60)
                    ->width(50),
                    
                TextColumn::make("name")
                ->sortable(),
                TextColumn::make("price")
                ->sortable()
                ->money('IDR', true),
                TextColumn::make('stock')
                    ->label('Stock')
                    ->sortable()
                    ->color(fn($state) => match (true) {
                        $state <= 0 => 'danger',
                        $state <= 20 => 'warning',
                        default => 'success',
                    }),
                TextColumn::make('category.name')
                    ->label('Category')
                    ->badge()
                    ->color('info')
                    ->searchable()
                    ->sortable(),
            ])
            ->filters([
                TrashedFilter::make(),
                SelectFilter::make('category_id')
                    ->label('Category')
                    ->relationship('category', 'name'),
                Filter::make('price_range')
                    ->form([
                        TextInput::make('price_min')
                            ->numeric(),
                        TextInput::make('price_max')
                            ->numeric(),
                    ])
                    ->query(fn (Builder $query, array $data) => $query
                        ->when($data['price_min'] ?? null, fn (Builder $query, $priceMin) => $query->where('price', '>=', $priceMin))
                        ->when($data['price_max'] ?? null, fn (Builder $query, $priceMax) => $query->where('price', '<=', $priceMax))),
                Filter::make('stock_range')
                    ->form([
                        TextInput::make('stock_min')
                            ->label('Min Stock')
                            ->numeric(),
                        TextInput::make('stock_max')
                            ->label('Max Stock')
                            ->numeric(),
                    ]),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
