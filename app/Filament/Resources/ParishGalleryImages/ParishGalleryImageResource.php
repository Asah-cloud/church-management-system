<?php

namespace App\Filament\Resources\ParishGalleryImages;

use App\Filament\Resources\ParishGalleryImages\Pages\CreateParishGalleryImage;
use App\Filament\Resources\ParishGalleryImages\Pages\EditParishGalleryImage;
use App\Filament\Resources\ParishGalleryImages\Pages\ListParishGalleryImages;
use App\Models\ParishGalleryImage;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

/**
 * Staff-managed public website gallery. The active flag permits a photo to be
 * removed from the slideshow without deleting it, while sort order controls
 * the first image and sequence used by the paired carousel.
 */
class ParishGalleryImageResource extends Resource
{
    protected static ?string $model = ParishGalleryImage::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoto;

    protected static ?string $navigationLabel = 'Parish Gallery Images';

    protected static string|UnitEnum|null $navigationGroup = 'Settings';

    protected static ?int $navigationSort = 11;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Gallery image')
                ->description('Photos uploaded here rotate through the left and right slideshow on the public parish website.')
                ->columns(2)
                ->components([
                    FileUpload::make('image_path')
                        ->label('Photo')
                        ->image()
                        ->disk('public')
                        ->directory('parish-gallery')
                        ->required()
                        ->columnSpanFull(),
                    TextInput::make('title')->required()->maxLength(255),
                    TextInput::make('sort_order')
                        ->label('Display order')
                        ->numeric()
                        ->default(0)
                        ->helperText('Lower numbers appear first.'),
                    Textarea::make('caption')->rows(3)->columnSpanFull(),
                    Toggle::make('is_active')
                        ->label('Show on public website')
                        ->default(true),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image_path')->label('Photo')->disk('public'),
                TextColumn::make('title')->searchable()->sortable(),
                TextColumn::make('sort_order')->label('Order')->sortable(),
                IconColumn::make('is_active')->label('Visible')->boolean(),
                TextColumn::make('updated_at')->label('Last changed')->dateTime()->sortable(),
            ])
            ->defaultSort('sort_order')
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListParishGalleryImages::route('/'),
            'create' => CreateParishGalleryImage::route('/create'),
            'edit' => EditParishGalleryImage::route('/{record}/edit'),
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
