<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use App\Models\Product;
use App\Models\Customer;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Products', Product::count())
                ->description('Number of products in catalog')
                ->descriptionIcon('heroicon-o-cube')
                ->color('info'),

            Stat::make('Total Customers', Customer::count())
                ->description('Registered customers')
                ->descriptionIcon('heroicon-o-users')
                ->color('success'),

            Stat::make('Total Orders', Order::count())
                ->description('All-time orders')
                ->descriptionIcon('heroicon-o-shopping-cart')
                ->color('primary'),

            Stat::make('Total Revenue', number_format(Order::sum('total_amount'), 2))
                ->description('ETB revenue')
                ->descriptionIcon('heroicon-o-banknotes')
                ->color('amber'),
        ];
    }
}
