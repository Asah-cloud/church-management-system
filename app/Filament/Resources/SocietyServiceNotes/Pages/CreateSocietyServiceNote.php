<?php

namespace App\Filament\Resources\SocietyServiceNotes\Pages;

use App\Filament\Resources\SocietyServiceNotes\SocietyServiceNoteResource;
use Filament\Resources\Pages\CreateRecord;

class CreateSocietyServiceNote extends CreateRecord
{
    protected static string $resource = SocietyServiceNoteResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return SocietyServiceNoteResource::prepareDataForCurrentUser($data);
    }
}
