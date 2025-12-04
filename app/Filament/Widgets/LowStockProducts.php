<?php

namespace App\Filament\Widgets;

use App\Models\Product;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LowStockProducts extends TableWidget
{
    protected static ?string $heading = 'Low Stock Products';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Product::query()
                    ->where('stock', '<', 5)
                    ->orderBy('stock')
                    ->limit(5)
            )
            ->columns([
                TextColumn::make('name')
                    ->label('Product'),

                TextColumn::make('stock')
                    ->label('Stock')
                    ->color(fn ($record) => $record->stock < 3 ? 'danger' : 'warning'),

                TextColumn::make('price')
                    ->money('etb')
                    ->label('Price'),
            ]);
    }
}
