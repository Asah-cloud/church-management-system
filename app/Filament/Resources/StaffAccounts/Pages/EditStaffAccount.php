<?php

namespace App\Filament\Resources\StaffAccounts\Pages;

use App\Filament\Resources\StaffAccounts\StaffAccountResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditStaffAccount extends EditRecord
{
    protected static string $resource = StaffAccountResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['system_role'] = $this->getRecord()->getRoleNames()->first();

        return $data;
    }

    protected function afterSave(): void
    {
        StaffAccountResource::syncPrimaryRole(
            $this->getRecord(),
            (string) ($this->form->getRawState()['system_role'] ?? ''),
        );
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
