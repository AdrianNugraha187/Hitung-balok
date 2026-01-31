<?php

namespace App\Filament\Resources\Baloks;

use App\Filament\Resources\Baloks\Pages\CreateBalok;
use App\Filament\Resources\Baloks\Pages\EditBalok;
use App\Filament\Resources\Baloks\Pages\ListBaloks;
use App\Filament\Resources\Baloks\Schemas\BalokForm;
use App\Filament\Resources\Baloks\Tables\BaloksTable;
use App\Models\Balok;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class BalokResource extends Resource
{
    protected static ?string $model = Balok::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Balok';

    public static function form(Schema $schema): Schema
    {
        return BalokForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BaloksTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBaloks::route('/'),
            'create' => CreateBalok::route('/create'),
            'edit' => EditBalok::route('/{record}/edit'),
        ];
    }
}
