<?php

namespace App\Filament\Resources\MemberFeedback;

use App\Filament\Resources\MemberFeedback\Pages\EditMemberFeedback;
use App\Filament\Resources\MemberFeedback\Pages\ListMemberFeedback;
use App\Models\MemberFeedback;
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

class MemberFeedbackResource extends Resource
{
    protected static ?string $model = MemberFeedback::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChatBubbleLeftRight;

    protected static ?string $navigationLabel = 'Member Feedback';

    protected static string|UnitEnum|null $navigationGroup = 'Communication';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Member feedback')
                ->description('Review the message and provide a response that the member can read in the portal.')
                ->columns(2)
                ->components([
                    TextInput::make('category')
                        ->formatStateUsing(fn (?string $state): string => str($state ?? '')->replace('_', ' ')->title()->toString())
                        ->disabled()
                        ->dehydrated(false),
                    TextInput::make('rating')
                        ->suffix(' / 5')
                        ->disabled()
                        ->dehydrated(false)
                        ->placeholder('No rating'),
                    TextInput::make('subject')
                        ->disabled()
                        ->dehydrated(false)
                        ->columnSpanFull(),
                    Textarea::make('message')
                        ->rows(6)
                        ->disabled()
                        ->dehydrated(false)
                        ->columnSpanFull(),
                    Select::make('status')
                        ->options([
                            'new' => 'New',
                            'in_review' => 'In review',
                            'resolved' => 'Resolved',
                        ])
                        ->required(),
                    Textarea::make('admin_response')
                        ->label('Response to member')
                        ->rows(5)
                        ->maxLength(3000)
                        ->helperText('This response is visible only to the member who sent the feedback.')
                        ->columnSpanFull(),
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
                TextColumn::make('category')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => str($state)->replace('_', ' ')->title()->toString())
                    ->color(fn (string $state): string => match ($state) {
                        'complaint' => 'danger',
                        'suggestion' => 'info',
                        'compliment' => 'success',
                        default => 'warning',
                    }),
                TextColumn::make('rating')
                    ->formatStateUsing(fn (?int $state): string => $state ? str_repeat('★', $state) : '—')
                    ->color('warning'),
                TextColumn::make('subject')
                    ->searchable()
                    ->limit(40),
                TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => str($state)->replace('_', ' ')->title()->toString())
                    ->color(fn (string $state): string => match ($state) {
                        'new' => 'warning',
                        'in_review' => 'info',
                        'resolved' => 'success',
                    }),
                TextColumn::make('created_at')
                    ->label('Received')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->options([
                    'new' => 'New',
                    'in_review' => 'In review',
                    'resolved' => 'Resolved',
                ]),
                SelectFilter::make('category')->options([
                    'app_review' => 'Portal review',
                    'suggestion' => 'Suggestion',
                    'complaint' => 'Complaint / problem',
                    'compliment' => 'Compliment',
                ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordUrl(fn (MemberFeedback $record): string => static::getUrl('edit', ['record' => $record]));
    }

    public static function getNavigationBadge(): ?string
    {
        $count = MemberFeedback::query()->where('status', 'new')->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMemberFeedback::route('/'),
            'edit' => EditMemberFeedback::route('/{record}/edit'),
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
