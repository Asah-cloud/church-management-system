<?php

namespace App\Filament\Resources\ParishWebsiteSettings;

use App\Filament\Resources\ParishWebsiteSettings\Pages\EditParishWebsiteSetting;
use App\Filament\Resources\ParishWebsiteSettings\Pages\ListParishWebsiteSettings;
use App\Models\ParishWebsiteSetting;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

/**
 * The single editable content record for the public landing page. Creation and
 * deletion are disabled because `ParishWebsiteSetting::current()` always gives
 * the public site one predictable configuration record to read.
 */
class ParishWebsiteSettingResource extends Resource
{
    protected static ?string $model = ParishWebsiteSetting::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedGlobeAlt;

    protected static ?string $navigationLabel = 'Parish Website Settings';

    protected static string|UnitEnum|null $navigationGroup = 'Settings';

    protected static ?int $navigationSort = 10;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Landing page hero')
                ->description('The first message visitors see when they open the parish website.')
                ->columns(2)
                ->components([
                    TextInput::make('hero_eyebrow')->label('Small heading')->required()->maxLength(255),
                    TextInput::make('hero_title')->label('Main heading')->required()->maxLength(255),
                    Textarea::make('hero_description')->label('Welcome message')->required()->rows(3)->columnSpanFull(),
                ]),

            Section::make('Parish history')
                ->description('Use a blank line between paragraphs. This content is shown in the public Our History section.')
                ->components([
                    TextInput::make('history_heading')->label('History heading')->required()->maxLength(255),
                    Textarea::make('history_content')->label('History')->required()->rows(12)->columnSpanFull(),
                ]),

            Section::make('Outstations and mission')
                ->columns(2)
                ->components([
                    Textarea::make('outstations_intro')->label('Outstations introduction')->required()->rows(4)->columnSpanFull(),
                    TextInput::make('outstation_one_name')->label('First outstation name')->required()->maxLength(255),
                    TextInput::make('outstation_one_location')->label('First outstation location')->required()->maxLength(255),
                    TextInput::make('outstation_two_name')->label('Second outstation name')->required()->maxLength(255),
                    TextInput::make('outstation_two_location')->label('Second outstation location')->required()->maxLength(255),
                    TextInput::make('mission_title')->label('Mission heading')->required()->maxLength(255),
                    Textarea::make('mission_description')->label('Mission statement')->required()->rows(4),
                ]),

            Section::make('Parish life and gallery')
                ->description('Gallery photos themselves are uploaded in Settings → Parish Gallery Images.')
                ->columns(2)
                ->components([
                    TextInput::make('parish_life_heading')->label('Parish life heading')->required()->maxLength(255),
                    TextInput::make('gallery_heading')->label('Gallery heading')->required()->maxLength(255),
                    Textarea::make('parish_life_description')->label('Parish life introduction')->required()->rows(4),
                    Textarea::make('gallery_description')->label('Gallery introduction')->required()->rows(4),
                    Textarea::make('parish_life_groups')
                        ->label('Parish organisations and ministries')
                        ->helperText('Enter one organisation or ministry per line.')
                        ->required()
                        ->rows(10)
                        ->columnSpanFull(),
                ]),

            Section::make('Social media links')
                ->description('Only links entered here will be shown on the public parish website.')
                ->columns(2)
                ->components([
                    TextInput::make('facebook_url')->label('Facebook link')->url()->maxLength(255),
                    TextInput::make('instagram_url')->label('Instagram link')->url()->maxLength(255),
                    TextInput::make('youtube_url')->label('YouTube link')->url()->maxLength(255),
                    TextInput::make('whatsapp_url')
                        ->label('WhatsApp link')
                        ->url()
                        ->placeholder('https://wa.me/233XXXXXXXXX')
                        ->maxLength(255),
                    Repeater::make('additional_social_links')
                        ->label('Additional social media links')
                        ->helperText('Add TikTok, LinkedIn, X, Telegram, or another official parish account. Each saved link appears on the public website.')
                        ->schema([
                            Select::make('platform')
                                ->label('Platform')
                                ->options([
                                    'tiktok' => 'TikTok',
                                    'linkedin' => 'LinkedIn',
                                    'x' => 'X (Twitter)',
                                    'telegram' => 'Telegram',
                                    'other' => 'Other website / social platform',
                                ])
                                ->required(),
                            TextInput::make('label')
                                ->label('Display name (optional)')
                                ->maxLength(100)
                                ->placeholder('e.g. Parish Youth TikTok'),
                            TextInput::make('url')
                                ->label('Link')
                                ->url()
                                ->required()
                                ->maxLength(255)
                                ->columnSpanFull(),
                        ])
                        ->columns(2)
                        ->addActionLabel('Add social media link')
                        ->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('facebook_url')->label('Facebook')->placeholder('Not configured')->limit(35),
                TextColumn::make('instagram_url')->label('Instagram')->placeholder('Not configured')->limit(35),
                TextColumn::make('youtube_url')->label('YouTube')->placeholder('Not configured')->limit(35),
                TextColumn::make('whatsapp_url')->label('WhatsApp')->placeholder('Not configured')->limit(35),
                TextColumn::make('additional_social_links')
                    ->label('Other links')
                    ->formatStateUsing(fn (?array $state): string => count($state ?? []).' configured'),
                TextColumn::make('updated_at')->label('Last changed')->dateTime()->sortable(),
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListParishWebsiteSettings::route('/'),
            'edit' => EditParishWebsiteSetting::route('/{record}/edit'),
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
