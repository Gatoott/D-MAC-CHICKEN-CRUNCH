<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Support\RawJs;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                FileUpload::make('photo')
                    ->image() 
                    ->directory('products') 
                    ->imagePreviewHeight('150')
                    ->imageEditor()
                    ->imageEditorAspectRatioOptions([
                        '1:1',
                    ])
                    ->imageEditorMode(2) 
                    ->columnSpanFull()
                    ->required(),
                TextInput::make('name')
                    ->required(),
                TextInput::make('price')
                    ->required()
                    ->numeric()
                    ->prefix('Rp')
                    ->mask(RawJs::make('$money($input)'))
                    ->stripCharacters(','),
                Select::make('category_id')
                    ->required()
                    ->label('Kategori')
                    ->relationship('category', 'name')
                    ->searchable()
                    ->preload(),
                TextInput::make('stock')
                    ->required()
                    ->numeric(),
                Textarea::make('description')
                    ->nullable()
                    ->columnSpanFull(),
                Toggle::make('status')
                    ->label('availability')
                    ->required()
                    ->helperText('no/yes'),
            ]);
    }
}
