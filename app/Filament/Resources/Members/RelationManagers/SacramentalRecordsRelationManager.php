<?php

namespace App\Filament\Resources\Members\RelationManagers;

use App\Models\SacramentalRecord;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SacramentalRecordsRelationManager extends RelationManager
{
    protected static string $relationship = 'sacramentalRecords';

    protected static ?string $recordTitleAttribute = 'sacrament';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('sacrament')
                    ->options(SacramentalRecord::SACRAMENTS)
                    ->required(),
                DatePicker::make('date'),
                TextInput::make('parish'),
                TextInput::make('priest'),
                TextInput::make('certificate_number'),
                FileUpload::make('certificate_path')
                    ->label('Certificate')
                    ->disk('public')
                    ->directory('sacramental-certificates')
                    ->columnSpanFull(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('sacrament_label')
                    ->label('Sacrament')
                    ->badge(),
                TextColumn::make('date')
                    ->date(),
                TextColumn::make('parish'),
                TextColumn::make('priest'),
                TextColumn::make('certificate_number'),
            ])
            ->headerActions([
                CreateAction::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
