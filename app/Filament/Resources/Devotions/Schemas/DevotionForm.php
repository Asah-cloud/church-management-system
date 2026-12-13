<?php

namespace App\Filament\Resources\Devotions\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class DevotionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required(),

                FileUpload::make('image_path')
                    ->label('Devotion image')
                    ->image()
                    ->disk('public') // saves to storage/app/public instead of the default private disk
                    ->directory('devotions/images'),

                Textarea::make('description')
                    ->required()
                    ->columnSpanFull(),

                DatePicker::make('devotion_date')
                    ->required()
                    ->default(now()), // defaults to today, but admin can change it

                Toggle::make('is_published')
                    ->default(true),
            ]);
    }
}