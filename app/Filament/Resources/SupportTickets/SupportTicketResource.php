<?php

namespace App\Filament\Resources\SupportTickets;

use App\Filament\Resources\SupportTickets\Pages\EditSupportTicket;
use App\Filament\Resources\SupportTickets\Pages\ListSupportTickets;
use App\Filament\Resources\SupportTickets\RelationManagers\RepliesRelationManager;
use App\Models\SupportTicket;
use BackedEnum;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class SupportTicketResource extends Resource
{
    protected static ?string $model = SupportTicket::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedEnvelopeOpen;

    protected static ?string $navigationLabel = 'Member Messages';

    protected static string|UnitEnum|null $navigationGroup = 'Communication';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Conversation')
                ->description('Read the member’s original message, set its status, and use the Replies tab to respond privately.')
                ->columns(2)
                ->components([
                    TextInput::make('member.parish_id')
                        ->label('Parish ID')
                        ->disabled()
                        ->dehydrated(false),
                    TextInput::make('member.full_name')
                        ->label('Member')
                        ->disabled()
                        ->dehydrated(false),
                    TextInput::make('subject')
                        ->disabled()
                        ->dehydrated(false)
                        ->columnSpanFull(),
                    Textarea::make('message')
                        ->label('Original message')
                        ->rows(6)
                        ->disabled()
                        ->dehydrated(false)
                        ->columnSpanFull(),
                    Select::make('status')
                        ->options([
                            'open' => 'Open',
                            'in_progress' => 'In progress',
                            'closed' => 'Closed',
                        ])
                        ->required(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('member.parish_id')
                    ->label('Parish ID')
                    ->searchable(),
                TextColumn::make('member.full_name')
                    ->label('Member')
                    ->searchable(['first_name', 'other_name', 'surname'])
                    ->sortable(),
                TextColumn::make('subject')
                    ->searchable()
                    ->limit(50),
                TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => str($state)->replace('_', ' ')->title()->toString())
                    ->color(fn (string $state): string => match ($state) {
                        'open' => 'warning',
                        'in_progress' => 'info',
                        'closed' => 'gray',
                    }),
                TextColumn::make('last_reply_at')
                    ->label('Last activity')
                    ->dateTime()
                    ->sortable()
                    ->placeholder('—'),
                TextColumn::make('created_at')
                    ->label('Opened')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')->options([
                    'open' => 'Open',
                    'in_progress' => 'In progress',
                    'closed' => 'Closed',
                ]),
            ])
            ->defaultSort('last_reply_at', 'desc')
            ->recordUrl(fn (SupportTicket $record): string => static::getUrl('edit', ['record' => $record]));
    }

    public static function getRelations(): array
    {
        return [
            RepliesRelationManager::class,
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        $count = SupportTicket::query()->where('status', 'open')->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSupportTickets::route('/'),
            'edit' => EditSupportTicket::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return static::staffUser();
    }

    public static function canEdit(Model $record): bool
    {
        return static::staffUser();
    }

    private static function staffUser(): bool
    {
        return auth()->user()?->canManageMemberCommunication() ?? false;
    }
}
