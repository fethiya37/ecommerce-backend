<?php

namespace App\Filament\Widgets;

use App\Models\OrderItem;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Support\Collection;

class TopSellingProducts extends TableWidget
{
    protected static ?string $heading = 'Top Selling Products';


    public function getTableRecords(): Collection
    {
        return OrderItem::query()
            ->selectRaw('product_id, SUM(quantity) as qty_total')
            ->groupBy('product_id')
            ->orderByDesc('qty_total')
            ->with('product')   
            ->limit(5)
            ->get();
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('product.name')
                    ->label('Product'),

                Tables\Columns\TextColumn::make('qty_total')
                    ->label('Quantity Sold'),

                Tables\Columns\TextColumn::make('product.price')
                    ->money('etb')
                    ->label('Price'),
            ])
            ->paginated(false);
    }
}
