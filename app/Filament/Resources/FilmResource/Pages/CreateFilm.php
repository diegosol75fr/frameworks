<?php

namespace App\Filament\Resources\FilmResource\Pages;

use App\Filament\Resources\FilmResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Storage;

class CreateFilm extends CreateRecord
{
    protected static string $resource = FilmResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Remove poster_upload from data as it's not a database field
        unset($data['poster_upload']);

        return $data;
    }

    protected function afterCreate(): void
    {
        // Handle poster upload after record is created
        $formData = $this->form->getState();
        if (isset($formData['poster_upload']) && $formData['poster_upload']) {
            $this->record->clearMediaCollection('poster');
            $filePath = Storage::disk('public')->path($formData['poster_upload']);
            if (file_exists($filePath)) {
                $this->record->addMedia($filePath)
                    ->toMediaCollection('poster');
            }
        }
    }
}
