<?php

namespace App\Filament\Resources\Members;

use App\Filament\Resources\Members\Pages\CreateMember;
use App\Filament\Resources\Members\Pages\EditMember;
use App\Filament\Resources\Members\Pages\ListMembers;
use App\Filament\Resources\Members\Pages\ViewMember;
use App\Filament\Resources\Members\RelationManagers\CommitteesRelationManager;
use App\Filament\Resources\Members\RelationManagers\EducationsRelationManager;
use App\Filament\Resources\Members\RelationManagers\MinistriesRelationManager;
use App\Filament\Resources\Members\RelationManagers\SacramentalRecordsRelationManager;
use App\Filament\Resources\Members\RelationManagers\SocietiesRelationManager;
use App\Filament\Resources\Members\Schemas\MemberForm;
use App\Filament\Resources\Members\Tables\MembersTable;
use App\Models\Member;
use App\Models\User;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class MemberResource extends Resource
{
    protected static ?string $model = Member::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    protected static ?string $recordTitleAttribute = 'first_name';

    public static function getNavigationBadge(): ?string
    {
        $count = static::getModel()::query()->where('needs_review', true)->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function form(Schema $schema): Schema
    {
        return MemberForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MembersTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            EducationsRelationManager::class,
            SocietiesRelationManager::class,
            CommitteesRelationManager::class,
            MinistriesRelationManager::class,
            SacramentalRecordsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMembers::route('/'),
            'create' => CreateMember::route('/create'),
            'view' => ViewMember::route('/{record}/view'),
            'edit' => EditMember::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        $user = auth()->user();

        if ($user instanceof User && $user->isSocietySecretary()) {
            return $query->whereHas('societies', function (Builder $societies) use ($user): void {
                $societies
                    ->whereKey($user->assigned_society_id)
                    ->where('member_society.is_current', true);
            });
        }

        return $query;
    }

    public static function canViewAny(): bool
    {
        return auth()->user()?->canViewMembers() ?? false;
    }

    public static function canView(Model $record): bool
    {
        return $record instanceof Member
            && (auth()->user()?->canViewMember($record) ?? false);
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->canManageMembers() ?? false;
    }

    public static function canEdit(Model $record): bool
    {
        return auth()->user()?->canManageMembers() ?? false;
    }

    public static function canDelete(Model $record): bool
    {
        return auth()->user()?->canDeleteMembers() ?? false;
    }

    public static function canDeleteAny(): bool
    {
        return auth()->user()?->canDeleteMembers() ?? false;
    }
}
