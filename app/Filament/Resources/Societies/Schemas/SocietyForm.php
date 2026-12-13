<?php

namespace App\Filament\Resources\Societies\Schemas;

use App\Models\Society;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SocietyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->unique(ignoreRecord: true),

                Select::make('category')
                    ->label('Society type')
                    ->options(Society::CATEGORIES)
                    ->default('general')
                    ->required(),

                Textarea::make('description')
                    ->columnSpanFull(),
            ]);
    }
}
