<?php

namespace App\Filament\Resources\Donations\Schemas;

use App\Models\Donation;
use App\Models\Member;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class DonationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('member_id')
                    ->label('Member (optional)')
                    ->options(fn () => Member::query()->get()->mapWithKeys(
                        fn ($m) => [$m->id => "{$m->first_name} {$m->surname}"]
                    ))
                    ->searchable()
                    ->helperText('Leave blank for a walk-in or anonymous donor.'),

                TextInput::make('donor_name')
                    ->label('Donor Name (if not a registered member)')
                    ->helperText('e.g. "Anonymous" or a walk-in visitor\'s name.'),

                Select::make('category')
                    ->options(Donation::CATEGORIES)
                    ->required(),

                TextInput::make('amount')
                    ->numeric()
                    ->prefix('₵')
                    ->required(),

                Select::make('payment_method')
                    ->options(Donation::PAYMENT_METHODS)
                    ->required(),

                DatePicker::make('date')
                    ->required()
                    ->default(now()),

                TextInput::make('receipt_number')
                    ->label('Receipt Number')
                    ->disabled()
                    ->dehydrated(false)
                    ->visibleOn('edit')
                    ->helperText('Auto-generated on save.'),

                Textarea::make('notes')
                    ->columnSpanFull(),
            ]);
    }
}
