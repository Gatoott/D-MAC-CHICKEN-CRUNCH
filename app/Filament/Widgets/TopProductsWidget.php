<?php

namespace App\Filament\Widgets;

use App\Models\Product;
use Filament\Widgets\TableWidget as BaseWidget;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

class TopProductsWidget extends BaseWidget
{
    protected static ?int $sort = 3;
    protected int|string|array $columnSpan = 'full';

    protected static ?string $heading = 'Produk Terlaris';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Product::query()
                    ->withSum('transactionItems as total_terjual', 'qty')
                    ->orderByDesc('total_terjual')
                    ->limit(5)
            )
            ->columns([
                TextColumn::make('name')->label('Produk'),
                TextColumn::make('total_terjual')->label('Terjual'),
            ]);
    }
}