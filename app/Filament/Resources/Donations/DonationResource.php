<?php

namespace App\Filament\Resources\Donations;

use App\Filament\Resources\Donations\Pages\CreateDonation;
use App\Filament\Resources\Donations\Pages\EditDonation;
use App\Filament\Resources\Donations\Pages\ListDonations;
use App\Filament\Resources\Donations\Schemas\DonationForm;
use App\Filament\Resources\Donations\Tables\DonationsTable;
use App\Models\Donation;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class DonationResource extends Resource
{
    protected static ?string $model = Donation::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|UnitEnum|null $navigationGroup = 'Donations';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'donation';

    public static function form(Schema $schema): Schema
    {
        return DonationForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DonationsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDonations::route('/'),
            'create' => CreateDonation::route('/create'),
            'edit' => EditDonation::route('/{record}/edit'),
        ];
    }

    /**
     * Only users with the Admin role can see or access Donations at all —
     * it won't even appear in the sidebar for Pastor/Staff.
     */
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
