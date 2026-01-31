<?php

namespace App\Filament\Resources\Baloks\Pages;

use App\Filament\Resources\Baloks\BalokResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditBalok extends EditRecord
{
    protected static string $resource = BalokResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
