<?php

namespace App\Filament\Resources\Vendedors\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class VendedorForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),

                TextInput::make('email')
                    ->email()
                    ->required(),

                TextInput::make('phone')
                    ->tel()
                    ->maxLength(20),
            ]);
    }
}