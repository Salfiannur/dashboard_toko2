<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Section;



class ProductForm
{
    public static function configure(Schema $schema): Schema
    { return $schema
        ->columns(2)
        ->components([
            TextInput::make('name')
                ->required()
                ->maxLength(255),
            
            TextInput::make('price')
                ->required()
                ->numeric()
                ->prefix('IDR'),
            TextInput::make('stock')
                ->label('Stock')
                ->required()
                ->numeric()
                ->minValue(0)
                ->default(0),

            FileUpload::make('image')
                ->image()
                ->directory('product-images')
                ->disk('public')
                ->visibility('public')
                ->imagePreviewHeight(200)
                ->openable(),
            
            Select::make('category_id')
                ->relationship('category', 'name')
                ->searchable()
                ->preload(),

            Section::make('Product Information')
                ->schema([
                    TextInput::make('name'),
                    TextInput::make('price')
                ]),

            Section::make('Media')
                ->schema([
                    FileUpload::make('image')
                ])
        ]);
    }
}
