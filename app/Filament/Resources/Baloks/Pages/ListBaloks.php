<?php

namespace App\Filament\Resources\Baloks\Pages;

use App\Filament\Resources\Baloks\BalokResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBaloks extends ListRecords
{
    protected static string $resource = BalokResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
