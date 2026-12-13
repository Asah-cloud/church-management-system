<?php

namespace App\Filament\Resources\StaffAccounts;

use App\Filament\Resources\StaffAccounts\Pages\CreateStaffAccount;
use App\Filament\Resources\StaffAccounts\Pages\EditStaffAccount;
use App\Filament\Resources\StaffAccounts\Pages\ListStaffAccounts;
use App\Filament\Resources\StaffAccounts\Schemas\StaffAccountForm;
use App\Filament\Resources\StaffAccounts\Tables\StaffAccountsTable;
use App\Models\User;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

/**
 * Manages staff identities and the one role assigned to each identity.
 * Access is deliberately restricted to Admin/Software Developer accounts;
 * business permissions are then enforced by methods on the User model.
 */
class StaffAccountResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static ?string $navigationLabel = 'Staff Accounts';

    protected static string|UnitEnum|null $navigationGroup = 'Administration';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return StaffAccountForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return StaffAccountsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListStaffAccounts::route('/'),
            'create' => CreateStaffAccount::route('/create'),
            'edit' => EditStaffAccount::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        $count = User::query()->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function canViewAny(): bool
    {
        return static::currentUserIsAdmin();
    }

    public static function canCreate(): bool
    {
        return static::currentUserIsAdmin();
    }

    public static function canEdit(Model $record): bool
    {
        return static::currentUserCanManageAccount($record);
    }

    public static function canDelete(Model $record): bool
    {
        return static::currentUserCanManageAccount($record);
    }

    public static function canDeleteAny(): bool
    {
        // Bulk deletion could let an Administrator remove a protected
        // Software Developer account. Accounts are deleted one at a time.
        return false;
    }

    public static function syncPrimaryRole(User $account, string $role): void
    {
        $actor = auth()->user();

        abort_unless(
            $actor instanceof User
                && $actor->canManageStaffAccounts()
                && in_array($role, $actor->assignableRoleNames(), true),
            403,
        );

        $account->syncRoles([$role]);

        if ($role !== User::ROLE_SOCIETY_SECRETARY) {
            $account->update(['assigned_society_id' => null]);
        }
    }

    private static function currentUserIsAdmin(): bool
    {
        return auth()->user()?->canManageStaffAccounts() ?? false;
    }

    private static function currentUserCanManageAccount(Model $record): bool
    {
        $actor = auth()->user();

        if (! $actor instanceof User || ! $actor->canManageStaffAccounts()) {
            return false;
        }

        return ! $record->isSoftwareDeveloper() || $actor->isSoftwareDeveloper();
    }
}
