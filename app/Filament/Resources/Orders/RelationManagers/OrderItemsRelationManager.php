<?php

namespace App\Filament\Resources\Orders\RelationManagers;

use App\Models\Product;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class OrderItemsRelationManager extends RelationManager
{
    protected static string $relationship = 'items';

    protected static ?string $title = 'Order Items';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('product_id')
                ->label('Product')
                ->relationship('product', 'name')
                ->preload()
                ->searchable()
                ->required()
                ->reactive(),

            Select::make('product_variant_id')
                ->label('Variant')
                ->options(function (callable $get) {
                    $productId = $get('product_id');

                    if (!$productId) {
                        return [];
                    }

                    return Product::find($productId)
                        ->variants()
                        ->pluck('name', 'id')
                        ->toArray();
                })
                ->searchable()
                ->nullable()
                ->reactive(),

            TextInput::make('quantity')
                ->numeric()
                ->default(1)
                ->required(),

            TextInput::make('unit_price')
                ->numeric()
                ->prefix('ETB')
                ->required()
                ->reactive()
                ->afterStateUpdated(function ($state, callable $set, callable $get) {
                    $qty = $get('quantity') ?? 1;
                    $set('line_total', $qty * $state);
                }),

            TextInput::make('line_total')
                ->numeric()
                ->prefix('ETB')
                ->required()
                ->disabled()
                ->dehydrated(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('product.name')
            ->columns([
                TextColumn::make('product.name')
                    ->label('Product')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('variant.name')
                    ->label('Variant')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('quantity')
                    ->sortable(),

                TextColumn::make('unit_price')
                    ->label('Unit Price')
                    ->money('ETB')
                    ->sortable(),

                TextColumn::make('line_total')
                    ->label('Total')
                    ->money('ETB')
                    ->sortable(),
            ])
            ->headerActions([
                CreateAction::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
