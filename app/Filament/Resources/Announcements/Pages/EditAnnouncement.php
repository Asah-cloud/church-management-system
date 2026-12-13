<?php

namespace App\Filament\Resources\Announcements\Pages;

use App\Filament\Resources\Announcements\AnnouncementResource;
use App\Models\Committee;
use App\Models\Member;
use App\Models\Ministry;
use App\Models\Society;
use App\Services\SmsAnnouncementService;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Illuminate\Support\Str;

class EditAnnouncement extends EditRecord
{
    protected static string $resource = AnnouncementResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('queueSmsBroadcast')
                ->label('Send by SMS')
                ->icon('heroicon-o-device-phone-mobile')
                ->color('warning')
                ->visible(fn (): bool => auth()->user()?->canSendSmsAnnouncements() ?? false)
                ->modalHeading('Send announcement by SMS')
                ->modalDescription('This queues one SMS for each selected member. It runs in the background and is recorded in SMS Broadcasts.')
                ->schema([
                    Textarea::make('message')
                        ->label('SMS message')
                        ->rows(5)
                        ->required()
                        ->maxLength(480)
                        ->default(fn (): string => Str::limit(
                            $this->getRecord()->title.': '.$this->getRecord()->description,
                            480,
                            '',
                        ))
                        ->helperText('Maximum 480 characters. SMS charges may apply for multiple message segments.'),
                    Select::make('audience_type')
                        ->label('Send to')
                        ->options([
                            'all' => 'All members with a phone number',
                            'membership_status' => 'Membership status',
                            'society' => 'Society members',
                            'ministry' => 'Ministry members',
                            'committee' => 'Committee members',
                            'individual' => 'Selected individuals',
                        ])
                        ->default('all')
                        ->required()
                        ->live()
                        ->afterStateUpdated(fn (Set $set) => $set('audience_ids', []))
                        ->helperText('Society, ministry, and committee broadcasts go only to members currently active in those groups.'),
                    Select::make('audience_ids')
                        ->label(fn (Get $get): string => match ($get('audience_type')) {
                            'membership_status' => 'Membership status(es)',
                            'society' => 'Society or societies',
                            'ministry' => 'Ministry or ministries',
                            'committee' => 'Committee or committees',
                            'individual' => 'Individual members',
                            default => 'Audience',
                        })
                        ->multiple()
                        ->options(fn (Get $get): array => $this->audienceOptions($get('audience_type')))
                        ->searchable()
                        ->preload()
                        ->visible(fn (Get $get): bool => $get('audience_type') !== 'all')
                        ->required(fn (Get $get): bool => $get('audience_type') !== 'all')
                        ->helperText('Choose one or more options for this audience.'),
                ])
                ->action(function (array $data): void {
                    $broadcast = app(SmsAnnouncementService::class)->queue(
                        $this->getRecord(),
                        auth()->user(),
                        $data['message'],
                        $data['audience_type'],
                        $data['audience_ids'] ?? null,
                    );

                    Notification::make()
                        ->title('SMS announcement queued')
                        ->body("{$broadcast->recipient_count} recipient(s) will receive this announcement.")
                        ->success()
                        ->send();
                }),
            DeleteAction::make(),
        ];
    }

    /**
     * @return array<int|string, string>
     */
    private function audienceOptions(?string $audienceType): array
    {
        return match ($audienceType) {
            'membership_status' => [
                'visitor' => 'Visitors',
                'new_convert' => 'New converts',
                'member' => 'Members',
                'inactive' => 'Inactive members',
            ],
            'society' => Society::query()->orderBy('name')->pluck('name', 'id')->all(),
            'ministry' => Ministry::query()->orderBy('name')->pluck('name', 'id')->all(),
            'committee' => Committee::query()->orderBy('name')->pluck('name', 'id')->all(),
            'individual' => Member::query()
                ->whereNotNull('phone')
                ->where('phone', '!=', '')
                ->orderBy('surname')
                ->orderBy('first_name')
                ->get()
                ->mapWithKeys(fn (Member $member): array => [
                    $member->id => "{$member->parish_id} — {$member->full_name}",
                ])
                ->all(),
            default => [],
        };
    }
}
