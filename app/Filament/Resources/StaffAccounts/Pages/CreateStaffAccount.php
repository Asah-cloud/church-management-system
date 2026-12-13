<?php

namespace App\Filament\Resources\StaffAccounts\Pages;

use App\Filament\Resources\StaffAccounts\StaffAccountResource;
use Filament\Resources\Pages\CreateRecord;

class CreateStaffAccount extends CreateRecord
{
    protected static string $resource = StaffAccountResource::class;

    protected function afterCreate(): void
    {
        StaffAccountResource::syncPrimaryRole(
            $this->getRecord(),
            (string) ($this->form->getRawState()['system_role'] ?? ''),
        );
    }
}
