<?php

namespace App\Filament\Resources\Members\Pages;

use App\Filament\Resources\Members\MemberResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Str;

class EditMember extends EditRecord
{
    protected static string $resource = MemberResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('previewProfile')
                ->label('Preview / Print')
                ->icon('heroicon-o-eye')
                ->color('gray')
                ->url(fn (): string => route('admin.members.preview', $this->getRecord()))
                ->openUrlInNewTab()
                ->visible(fn (): bool => auth()->user()?->canViewMember($this->getRecord()) ?? false),
            Action::make('markReviewed')
                ->label('Mark Reviewed')
                ->icon('heroicon-o-clipboard-document-check')
                ->color('success')
                ->visible(fn (): bool => $this->getRecord()->needs_review && (auth()->user()?->canReviewMembers() ?? false))
                ->modalDescription('This keeps the member active and records that a parish staff member has checked the profile.')
                ->schema([
                    Textarea::make('review_notes')
                        ->label('Review notes')
                        ->rows(4)
                        ->helperText('Optional. Record any correction made or follow-up needed.'),
                ])
                ->action(function (array $data): void {
                    $this->getRecord()->update([
                        'needs_review' => false,
                        'review_notes' => $data['review_notes'] ?? null,
                        'profile_reviewed_at' => now(),
                        'profile_reviewed_by' => auth()->id(),
                    ]);

                    Notification::make()
                        ->title('Member record reviewed')
                        ->success()
                        ->send();
                }),
            Action::make('resetPassword')
                ->label('Reset Password')
                ->icon('heroicon-o-key')
                ->color('warning')
                ->visible(fn (): bool => auth()->user()?->canManageMembers() ?? false)
                ->modalDescription('Set a temporary password and share it with the member securely. They will be required to change it after signing in.')
                ->schema([
                    TextInput::make('password')
                        ->label('Temporary Password')
                        ->password()
                        ->revealable()
                        ->required()
                        ->minLength(8)
                        ->same('password_confirmation'),
                    TextInput::make('password_confirmation')
                        ->label('Confirm Temporary Password')
                        ->password()
                        ->revealable()
                        ->required(),
                ])
                ->action(function (array $data): void {
                    $this->getRecord()->forceFill([
                        'password' => $data['password'],
                        'must_change_password' => true,
                        'remember_token' => Str::random(60),
                    ])->save();

                    Notification::make()
                        ->title('Temporary password set')
                        ->body('The member must change this password after signing in.')
                        ->success()
                        ->send();
                }),
            DeleteAction::make(),
        ];
    }
}
