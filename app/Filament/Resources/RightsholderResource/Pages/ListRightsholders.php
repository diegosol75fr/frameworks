<?php

namespace App\Filament\Resources\RightsholderResource\Pages;

use App\Filament\Resources\RightsholderResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListRightsholders extends ListRecords
{
    protected static string $resource = RightsholderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
