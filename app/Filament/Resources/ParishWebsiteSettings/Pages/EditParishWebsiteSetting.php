<?php

namespace App\Filament\Resources\ParishWebsiteSettings\Pages;

use App\Filament\Resources\ParishWebsiteSettings\ParishWebsiteSettingResource;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditParishWebsiteSetting extends EditRecord
{
    protected static string $resource = ParishWebsiteSettingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('back')
                ->label('Back to settings')
                ->url(ParishWebsiteSettingResource::getUrl('index'))
                ->color('gray'),
        ];
    }

    protected function getSavedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Parish website settings updated')
            ->body('Configured social media links are now visible on the public website.');
    }
}
