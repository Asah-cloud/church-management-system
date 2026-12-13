<?php

namespace App\Filament\Resources\Members\Pages;

use App\Filament\Resources\Members\MemberResource;
use App\Services\MemberImportService;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Facades\Storage;

class ListMembers extends ListRecords
{
    protected static string $resource = MemberResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('downloadImportTemplate')
                ->label('Import Template')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('gray')
                ->visible(fn (): bool => auth()->user()?->canAdministerPanel() ?? false)
                ->url(route('admin.members.import.template'))
                ->openUrlInNewTab(),
            Action::make('importMembers')
                ->label('Import Members')
                ->icon('heroicon-o-arrow-up-tray')
                ->visible(fn (): bool => auth()->user()?->canAdministerPanel() ?? false)
                ->modalHeading('Import parish members')
                ->modalDescription('Download the template first. The system validates every row before importing; if any row has an error, no members are created.')
                ->schema([
                    FileUpload::make('spreadsheet')
                        ->label('Completed member template')
                        ->disk('local')
                        ->directory('member-imports')
                        ->visibility('private')
                        ->acceptedFileTypes([
                            'text/csv',
                            'text/plain',
                            'application/vnd.ms-excel',
                            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                        ])
                        ->maxSize(5120)
                        ->required()
                        ->helperText('Excel (.xlsx, .xls) or CSV, maximum 5 MB.'),
                ])
                ->action(function (array $data): void {
                    $path = $data['spreadsheet'];

                    try {
                        $result = app(MemberImportService::class)->import(Storage::disk('local')->path($path));
                    } finally {
                        Storage::disk('local')->delete($path);
                    }

                    if ($result['errors'] !== []) {
                        $errors = collect($result['errors'])->take(5)->implode("\n");
                        $remaining = count($result['errors']) - 5;

                        Notification::make()
                            ->title('Import was not completed')
                            ->body($errors.($remaining > 0 ? "\nAnd {$remaining} more error(s)." : ''))
                            ->danger()
                            ->persistent()
                            ->send();

                        return;
                    }

                    Notification::make()
                        ->title('Members imported successfully')
                        ->body("{$result['created']} member(s) were added, marked for staff review, and sent a temporary-password SMS.")
                        ->success()
                        ->send();
                }),
            CreateAction::make(),
        ];
    }
}
