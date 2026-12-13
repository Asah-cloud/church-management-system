<?php

namespace App\Filament\Resources\SmsBroadcasts;

use App\Filament\Resources\SmsBroadcasts\Pages\ListSmsBroadcasts;
use App\Models\SmsBroadcast;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use UnitEnum;

/**
 * Read-only delivery audit for past announcement broadcasts. Sending happens
 * from the Announcement workflow; this page exposes audience, counts, status,
 * and failures without allowing historical communication records to be edited.
 */
class SmsBroadcastResource extends Resource
{
    protected static ?string $model = SmsBroadcast::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDevicePhoneMobile;

    protected static ?string $navigationLabel = 'SMS Broadcasts';

    protected static string|UnitEnum|null $navigationGroup = 'Communication';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->label('Announcement')
                    ->searchable()
                    ->limit(45),
                TextColumn::make('message')
                    ->wrap()
                    ->limit(70),
                TextColumn::make('audience')
                    ->label('Audience')
                    ->state(fn (SmsBroadcast $record): string => $record->audience_display)
                    ->wrap(),
                TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => str($state)->replace('_', ' ')->title()->toString())
                    ->color(fn (string $state): string => match ($state) {
                        'queued' => 'warning',
                        'sending' => 'info',
                        'completed' => 'success',
                        'completed_with_errors' => 'danger',
                    }),
                TextColumn::make('recipient_count')
                    ->label('Recipients')
                    ->alignCenter(),
                TextColumn::make('sent_count')
                    ->label('Sent')
                    ->alignCenter(),
                TextColumn::make('failed_count')
                    ->label('Failed')
                    ->alignCenter(),
                TextColumn::make('sentBy.name')
                    ->label('Queued by')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')
                    ->label('Queued')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('sent_at')
                    ->label('Finished')
                    ->dateTime()
                    ->placeholder('—')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')->options([
                    'queued' => 'Queued',
                    'sending' => 'Sending',
                    'completed' => 'Completed',
                    'completed_with_errors' => 'Completed with errors',
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSmsBroadcasts::route('/'),
        ];
    }

    public static function canViewAny(): bool
    {
        return auth()->user()?->canSendSmsAnnouncements() ?? false;
    }
}
