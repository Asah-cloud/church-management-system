<?php

namespace App\Filament\Resources\SocietyServiceNotes;

use App\Filament\Resources\SocietyServiceNotes\Pages\CreateSocietyServiceNote;
use App\Filament\Resources\SocietyServiceNotes\Pages\EditSocietyServiceNote;
use App\Filament\Resources\SocietyServiceNotes\Pages\ListSocietyServiceNotes;
use App\Models\Member;
use App\Models\Society;
use App\Models\SocietyServiceNote;
use App\Models\User;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class SocietyServiceNoteResource extends Resource
{
    protected static ?string $model = SocietyServiceNote::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected static ?string $navigationLabel = 'Society Service Notes';

    protected static string|UnitEnum|null $navigationGroup = 'Societies';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Service record')
                ->description('Record a member’s service, position, and contribution within a society.')
                ->columns(2)
                ->components([
                    Select::make('society_id')
                        ->label('Society')
                        ->options(fn (): array => static::availableSocieties())
                        ->default(fn (): ?int => auth()->user()?->assigned_society_id)
                        ->disabled(fn (): bool => auth()->user()?->isSocietySecretary() ?? false)
                        ->dehydrated()
                        ->live()
                        ->required(),
                    Select::make('member_id')
                        ->label('Member')
                        ->options(fn (Get $get): array => static::membersForSociety($get('society_id')))
                        ->searchable()
                        ->required()
                        ->helperText('Only members currently attached to the selected society are listed.'),
                    TextInput::make('position_held')
                        ->label('Position Held')
                        ->required()
                        ->maxLength(255),
                    DatePicker::make('date_started')
                        ->label('Date Started')
                        ->required(),
                    DatePicker::make('date_ended')
                        ->label('Date Ended')
                        ->helperText('Leave blank if the service is ongoing.'),
                    Textarea::make('achievements')
                        ->label('Achievements')
                        ->required()
                        ->rows(5)
                        ->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('society.name')->label('Society')->searchable()->sortable(),
                TextColumn::make('member.parish_id')->label('Parish ID')->searchable(),
                TextColumn::make('member.full_name')->label('Member')->searchable(['first_name', 'other_name', 'surname'])->sortable(),
                TextColumn::make('position_held')->label('Position Held')->searchable(),
                TextColumn::make('date_started')->label('Date Started')->date()->sortable(),
                TextColumn::make('date_ended')->label('Date Ended')->date()->placeholder('Present'),
                TextColumn::make('achievements')->label('Achievements')->limit(70)->wrap(),
            ])
            ->defaultSort('date_started', 'desc')
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSocietyServiceNotes::route('/'),
            'create' => CreateSocietyServiceNote::route('/create'),
            'edit' => EditSocietyServiceNote::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        $user = auth()->user();

        if ($user instanceof User && $user->isSocietySecretary()) {
            return $query->where('society_id', $user->assigned_society_id);
        }

        return $query;
    }

    public static function canViewAny(): bool
    {
        return auth()->user()?->canManageSocietyServiceNotes() ?? false;
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->canManageSocietyServiceNotes() ?? false;
    }

    public static function canEdit(Model $record): bool
    {
        return static::canManageRecord($record);
    }

    public static function canDelete(Model $record): bool
    {
        return static::canManageRecord($record);
    }

    public static function canDeleteAny(): bool
    {
        // Notes are deleted individually so their scope is always checked.
        return false;
    }

    /**
     * Forces a Society Secretary to their assigned society and verifies that
     * the selected member belongs to that society before a note is saved.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public static function prepareDataForCurrentUser(array $data): array
    {
        $user = auth()->user();

        abort_unless($user instanceof User && $user->canManageSocietyServiceNotes(), 403);

        if ($user->isSocietySecretary()) {
            $data['society_id'] = $user->assigned_society_id;
        }

        $societyId = (int) ($data['society_id'] ?? 0);
        $memberId = (int) ($data['member_id'] ?? 0);

        abort_unless($societyId > 0 && $memberId > 0, 403);

        $belongsToSociety = Member::query()
            ->whereKey($memberId)
            ->whereHas('societies', function (Builder $societies) use ($societyId): void {
                $societies
                    ->whereKey($societyId)
                    ->where('member_society.is_current', true);
            })
            ->exists();

        abort_unless($belongsToSociety, 403);

        return $data;
    }

    /**
     * @return array<int, string>
     */
    private static function availableSocieties(): array
    {
        $user = auth()->user();

        if ($user instanceof User && $user->isSocietySecretary()) {
            return Society::query()
                ->whereKey($user->assigned_society_id)
                ->pluck('name', 'id')
                ->all();
        }

        return Society::query()->orderBy('name')->pluck('name', 'id')->all();
    }

    /**
     * @return array<int, string>
     */
    private static function membersForSociety(mixed $societyId): array
    {
        if (blank($societyId)) {
            return [];
        }

        return Member::query()
            ->whereHas('societies', function (Builder $societies) use ($societyId): void {
                $societies
                    ->whereKey($societyId)
                    ->where('member_society.is_current', true);
            })
            ->orderBy('surname')
            ->orderBy('first_name')
            ->get()
            ->mapWithKeys(fn (Member $member): array => [
                $member->id => "{$member->parish_id} — {$member->full_name}",
            ])
            ->all();
    }

    private static function canManageRecord(Model $record): bool
    {
        $user = auth()->user();

        if (! $user instanceof User || ! $record instanceof SocietyServiceNote) {
            return false;
        }

        return $user->canAdministerPanel()
            || ($user->isSocietySecretary() && $record->society_id === $user->assigned_society_id);
    }
}
