<?php

namespace App\Filament\Resources\MemberFeedback\Pages;

use App\Filament\Resources\MemberFeedback\MemberFeedbackResource;
use Filament\Resources\Pages\EditRecord;

class EditMemberFeedback extends EditRecord
{
    protected static string $resource = MemberFeedbackResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        if (filled($data['admin_response'] ?? null)) {
            $data['responded_by'] = auth()->id();
            $data['responded_at'] = now();
        }

        return $data;
    }
}
