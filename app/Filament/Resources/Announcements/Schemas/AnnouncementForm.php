<?php

namespace App\Filament\Resources\Announcements\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class AnnouncementForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required(),

                Textarea::make('description')
                    ->required()
                    ->columnSpanFull(),

                FileUpload::make('image_path')
                    ->label('Slideshow image')
                    ->image()
                    ->disk('public') // saves to storage/app/public instead of the default private disk
                    ->directory('announcements/images'),

                FileUpload::make('attachment_path')
                    ->label('Attachment (optional)')
                    ->disk('public')
                    ->directory('announcements/attachments'),

                Toggle::make('is_published')
                    ->default(true)
                    ->helperText('Turn off to hide from the dashboard without deleting it.'),

                DateTimePicker::make('expires_at')
                    ->label('Expires at (optional)')
                    ->helperText('Leave blank to keep showing indefinitely.'),
            ]);
    }
}