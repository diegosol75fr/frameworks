<?php

namespace App\Filament\Resources\FilmResource\Pages;

use App\Filament\Resources\FilmResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Storage;

class EditFilm extends EditRecord
{
    protected static string $resource = FilmResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Note: FileUpload doesn't support pre-filling with existing files easily
        // The poster will need to be re-uploaded if changed
        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Remove poster_upload from data as it's not a database field
        unset($data['poster_upload']);

        return $data;
    }

    protected function afterSave(): void
    {
        // Handle poster upload after record is saved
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
