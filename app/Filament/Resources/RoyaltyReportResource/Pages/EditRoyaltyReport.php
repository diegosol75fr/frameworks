<?php

namespace App\Filament\Resources\RoyaltyReportResource\Pages;

use App\Filament\Resources\RoyaltyReportResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditRoyaltyReport extends EditRecord
{
    protected static string $resource = RoyaltyReportResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
