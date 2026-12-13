<?php

namespace App\Filament\Resources\DonationAlertSettings\Pages;

use App\Filament\Resources\DonationAlertSettings\DonationAlertSettingResource;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditDonationAlertSetting extends EditRecord
{
    protected static string $resource = DonationAlertSettingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('back')
                ->label('Back to settings')
                ->url(DonationAlertSettingResource::getUrl('index'))
                ->color('gray'),
        ];
    }

    protected function getSavedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Donation alert phone updated')
            ->body('Future donation payment requests will notify this number.');
    }
}
