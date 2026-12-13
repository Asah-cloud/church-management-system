<?php

namespace App\Filament\Resources\Societies;

use App\Filament\Resources\Societies\Pages\CreateSociety;
use App\Filament\Resources\Societies\Pages\EditSociety;
use App\Filament\Resources\Societies\Pages\ListSocieties;
use App\Filament\Resources\Societies\Schemas\SocietyForm;
use App\Filament\Resources\Societies\Tables\SocietiesTable;
use App\Models\Society;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class SocietyResource extends Resource
{
    protected static ?string $model = Society::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|UnitEnum|null $navigationGroup = 'Societies';

    protected static ?string $recordTitleAttribute = 'society';

    public static function form(Schema $schema): Schema
    {
        return SocietyForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SocietiesTable::configure($table);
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
            'index' => ListSocieties::route('/'),
            'create' => CreateSociety::route('/create'),
            'edit' => EditSociety::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return auth()->user()?->canAdministerPanel() ?? false;
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->canAdministerPanel() ?? false;
    }

    public static function canEdit(Model $record): bool
    {
        return auth()->user()?->canAdministerPanel() ?? false;
    }

    public static function canDelete(Model $record): bool
    {
        return auth()->user()?->canAdministerPanel() ?? false;
    }

    public static function canDeleteAny(): bool
    {
        return auth()->user()?->canAdministerPanel() ?? false;
    }
}
