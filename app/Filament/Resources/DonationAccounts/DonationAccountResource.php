<?php

namespace App\Filament\Resources\DonationAccounts;

use App\Filament\Resources\DonationAccounts\Pages\CreateDonationAccount;
use App\Filament\Resources\DonationAccounts\Pages\EditDonationAccount;
use App\Filament\Resources\DonationAccounts\Pages\ListDonationAccounts;
use App\Filament\Resources\DonationAccounts\Schemas\DonationAccountForm;
use App\Filament\Resources\DonationAccounts\Tables\DonationAccountsTable;
use App\Models\DonationAccount;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

/**
 * Manages the account-detail cards shown to members before they submit a
 * donation request. Finance-capable roles can update these cards without a
 * deployment when parish MoMo/bank details change.
 */
class DonationAccountResource extends Resource
{
    protected static ?string $model = DonationAccount::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCreditCard;

    protected static ?string $navigationLabel = 'Donation Account Cards';

    protected static string|UnitEnum|null $navigationGroup = 'Donations';

    protected static ?int $navigationSort = 3;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return DonationAccountForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DonationAccountsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDonationAccounts::route('/'),
            'create' => CreateDonationAccount::route('/create'),
            'edit' => EditDonationAccount::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return auth()->user()?->canManageDonations() ?? false;
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->canManageDonations() ?? false;
    }

    public static function canEdit(Model $record): bool
    {
        return auth()->user()?->canManageDonations() ?? false;
    }

    public static function canDelete(Model $record): bool
    {
        return auth()->user()?->canManageDonations() ?? false;
    }

    public static function canDeleteAny(): bool
    {
        return auth()->user()?->canManageDonations() ?? false;
    }
}
