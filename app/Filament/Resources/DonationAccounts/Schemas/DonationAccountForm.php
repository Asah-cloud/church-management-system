<?php

namespace App\Filament\Resources\DonationAccounts\Schemas;

use App\Models\DonationAccount;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class DonationAccountForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Donation card details')
                ->description('This information is shown to members on their Donations page before they submit a payment request.')
                ->components([
                    TextInput::make('title')
                        ->label('Card title')
                        ->required()
                        ->maxLength(255),
                    Select::make('theme')
                        ->label('Card design')
                        ->options(DonationAccount::THEMES)
                        ->default('navy')
                        ->required(),
                    TextInput::make('subtitle')
                        ->label('Short description')
                        ->maxLength(255)
                        ->columnSpanFull(),
                    KeyValue::make('payment_details')
                        ->label('Payment details')
                        ->keyLabel('Label')
                        ->keyPlaceholder('e.g. MTN MoMo')
                        ->valueLabel('Number or account name')
                        ->valuePlaceholder('e.g. 059 582 0302')
                        ->addActionLabel('Add payment detail')
                        ->reorderable()
                        ->required()
                        ->columnSpanFull(),
                    Textarea::make('instructions')
                        ->label('Member instruction (optional)')
                        ->rows(3)
                        ->maxLength(1000)
                        ->columnSpanFull(),
                    TextInput::make('sort_order')
                        ->label('Display order')
                        ->numeric()
                        ->minValue(0)
                        ->default(0)
                        ->helperText('Lower numbers appear first.'),
                    Toggle::make('is_active')
                        ->label('Show this card to members')
                        ->default(true),
                ]),
        ]);
    }
}
