<?php

namespace App\Filament\Resources\ParishGalleryImages\Pages;

use App\Filament\Resources\ParishGalleryImages\ParishGalleryImageResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListParishGalleryImages extends ListRecords
{
    protected static string $resource = ParishGalleryImageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Upload Parish Photo'),
        ];
    }
}
