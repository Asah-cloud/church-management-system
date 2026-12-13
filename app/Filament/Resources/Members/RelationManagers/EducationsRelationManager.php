<?php

namespace App\Filament\Resources\Members\RelationManagers;

use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class EducationsRelationManager extends RelationManager
{
    protected static string $relationship = 'educations';

    protected static ?string $recordTitleAttribute = 'institution_name';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('institution_name')
                    ->label('School Attended')
                    ->required(),
                Select::make('level')
                    ->label('Highest Qualification')
                    ->options([
                        'primary' => 'Primary',
                        'secondary' => 'Secondary',
                        'certificate' => 'Certificate',
                        'diploma' => 'Diploma',
                        'bachelor' => "Bachelor's",
                        'masters' => "Master's",
                        'doctorate' => 'Doctorate',
                        'other' => 'Other',
                    ])
                    ->required(),
                TextInput::make('field_of_study')
                    ->label('Course'),
                TextInput::make('qualification_obtained'),
                TextInput::make('professional_certifications')
                    ->label('Professional Certifications')
                    ->columnSpanFull(),
                TextInput::make('start_year')
                    ->numeric()
                    ->maxLength(4),
                TextInput::make('end_year')
                    ->label('Year Completed')
                    ->numeric()
                    ->maxLength(4),
                Toggle::make('is_completed')
                    ->default(true),
                Textarea::make('notes')
                    ->columnSpanFull(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('institution_name')
                    ->label('School Attended')
                    ->searchable(),
                TextColumn::make('level')
                    ->label('Highest Qualification')
                    ->badge(),
                TextColumn::make('field_of_study')
                    ->label('Course'),
                TextColumn::make('professional_certifications')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('end_year')
                    ->label('Year Completed'),
                IconColumn::make('is_completed')
                    ->boolean(),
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