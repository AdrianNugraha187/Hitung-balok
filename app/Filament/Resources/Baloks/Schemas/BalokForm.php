<?php

namespace App\Filament\Resources\Baloks\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class BalokForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('panjang')
                    ->required()
                    ->numeric(),
                TextInput::make('lebar')
                    ->required()
                    ->numeric(),
                TextInput::make('tinggi')
                    ->required()
                    ->numeric(),
                TextInput::make('luas_permukaan')
                    ->required()
                    ->numeric(),
                TextInput::make('volume')
                    ->required()
                    ->numeric(),
                TextInput::make('user_id')
                    ->numeric(),
            ]);
    }
}
