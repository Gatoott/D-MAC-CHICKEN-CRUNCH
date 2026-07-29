<?php

namespace App\Filament\Resources\Transactions\Pages;

use App\Filament\Resources\Transactions\TransactionResource;
use Filament\Actions\EditAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Resources\Pages\ViewRecord;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ViewTransaction extends ViewRecord
{
    protected static string $resource = TransactionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // EditAction::make(),
        ];
    }

    public function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Info Transaksi')
                    ->schema([
                        TextEntry::make('kode_transaksi'),
                        TextEntry::make('user.username')->label('Kasir'),
                        TextEntry::make('total')->money('IDR'),
                        TextEntry::make('created_at')->dateTime(),
                    ])->columns(2),

                Section::make('Produk yang Dipesan')
                    ->schema([
                        RepeatableEntry::make('items')
                            ->schema([
                                TextEntry::make('product.name')->label('Produk'),
                                TextEntry::make('qty'),
                                TextEntry::make('harga')->money('IDR'),
                                TextEntry::make('subtotal')->money('IDR'),
                            ])->columns(4),
                    ]),
            ]);
    }
}