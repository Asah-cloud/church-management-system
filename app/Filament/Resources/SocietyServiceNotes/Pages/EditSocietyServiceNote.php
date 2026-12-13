<?php

namespace App\Filament\Resources\SocietyServiceNotes\Pages;

use App\Filament\Resources\SocietyServiceNotes\SocietyServiceNoteResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditSocietyServiceNote extends EditRecord
{
    protected static string $resource = SocietyServiceNoteResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        return SocietyServiceNoteResource::prepareDataForCurrentUser($data);
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
