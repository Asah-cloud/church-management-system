<?php

namespace App\Filament\Resources\DonationAlertSettings;

use App\Filament\Resources\DonationAlertSettings\Pages\EditDonationAlertSetting;
use App\Filament\Resources\DonationAlertSettings\Pages\ListDonationAlertSettings;
use App\Models\DonationAlertSetting;
use App\Rules\InternationalPhoneNumber;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class DonationAlertSettingResource extends Resource
{
    protected static ?string $model = DonationAlertSetting::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDevicePhoneMobile;

    protected static ?string $navigationLabel = 'Donation Alert Settings';

    protected static string|UnitEnum|null $navigationGroup = 'Donations';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Finance SMS alert')
                ->description('This phone receives an SMS whenever a member submits a donation payment for verification.')
                ->components([
                    TextInput::make('donation_alert_phone')
                        ->label('Donation alert phone number')
                        ->tel()
                        ->placeholder('e.g. 024 123 4567 or +233 24 123 4567')
                        ->helperText('You can change this number at any time. Leave it blank to turn off donation-request SMS alerts.')
                        ->rule(new InternationalPhoneNumber),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('donation_alert_phone')
                    ->label('Alert recipient')
                    ->placeholder('Not configured'),
                TextColumn::make('updated_at')
                    ->label('Last changed')
                    ->dateTime()
                    ->placeholder('-'),
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDonationAlertSettings::route('/'),
            'edit' => EditDonationAlertSetting::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return auth()->user()?->canAdministerPanel() ?? false;
    }

    public static function canEdit(Model $record): bool
    {
        return auth()->user()?->canAdministerPanel() ?? false;
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }
}
