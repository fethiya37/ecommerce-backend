<?php

namespace App\Filament\Resources\Customers\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class CustomerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
                ->required()
                ->maxLength(255),

            TextInput::make('phone')
                ->label('Phone')
                ->tel()
                ->required()
                ->maxLength(50),

            TextInput::make('email')
                ->label('Email')
                ->email()
                ->maxLength(255)
                ->nullable(),

            Textarea::make('address')
                ->label('Address')
                ->rows(3)
                ->columnSpanFull(),
        ]);
    }
}
