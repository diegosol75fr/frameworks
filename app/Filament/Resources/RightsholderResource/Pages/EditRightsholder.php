<?php

namespace App\Filament\Resources\RightsholderResource\Pages;

use App\Filament\Resources\RightsholderResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditRightsholder extends EditRecord
{
    protected static string $resource = RightsholderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
