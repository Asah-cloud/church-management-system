<?php

namespace App\Filament\Resources\SocietyServiceNotes\Pages;

use App\Filament\Resources\SocietyServiceNotes\SocietyServiceNoteResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSocietyServiceNotes extends ListRecords
{
    protected static string $resource = SocietyServiceNoteResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
