<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LatestOrders extends TableWidget
{
    protected static ?string $heading = 'Latest Orders';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Order::query()->latest()->limit(5)
            )
            ->columns([
               TextColumn::make('id')
                    ->label('Order ID')
                    ->sortable(),

               TextColumn::make('customer.name')
                    ->label('Customer'),

               TextColumn::make('total_amount')
                    ->money('etb')
                    ->sortable(),

               TextColumn::make('status')
                    ->badge()
                    ->colors([
                        'warning' => 'pending',
                        'danger' => 'cancelled',
                        'success' => 'delivered',
                    ]),

               TextColumn::make('created_at')
                    ->since()
                    ->label('Ordered'),
            ]);
    }
}
