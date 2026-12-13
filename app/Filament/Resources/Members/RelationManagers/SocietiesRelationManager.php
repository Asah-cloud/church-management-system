<?php

namespace App\Filament\Resources\Members\RelationManagers;

use Filament\Actions\AttachAction;
use Filament\Actions\DetachAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Forms\Components\TextInput;

class SocietiesRelationManager extends RelationManager
{
    protected static string $relationship = 'societies';

    protected static ?string $recordTitleAttribute = 'name';

    /**
     * Form used both when attaching a new society to a member
     * and when editing an existing attachment's pivot data.
     */
   public function form(Schema $schema): Schema
{
    return $schema
        ->components([
            TextInput::make('membership_number'),
            TextInput::make('position_held')
                ->helperText('e.g. Chairperson, Secretary, Member'),
            DatePicker::make('date_started')
                ->label('Date Joined'),
            DatePicker::make('date_ended')
                ->helperText('Leave blank if they are still currently in this society.'),
            Toggle::make('is_current')
                ->label('Active')
                ->default(true),
        ]);
    }

    public function table(Table $table): Table
{
    return $table
        ->columns([
            TextColumn::make('name'),
            TextColumn::make('pivot.membership_number')
                ->label('Membership #'),
            TextColumn::make('pivot.position_held')
                ->label('Position'),
            TextColumn::make('pivot.date_started')
                ->label('Date Joined')
                ->date(),
            IconColumn::make('pivot.is_current')
                ->label('Active')
                ->boolean(),
        ])
        ->headerActions([
            AttachAction::make()
                ->schema(fn (Schema $schema) => $schema->components([
                    Select::make('recordId')
                        ->label('Society')
                        ->options(fn () => \App\Models\Society::pluck('name', 'id'))
                        ->searchable()
                        ->required(),
                    TextInput::make('membership_number'),
                    TextInput::make('position_held'),
                    DatePicker::make('date_started')
                        ->label('Date Joined'),
                    DatePicker::make('date_ended'),
                    Toggle::make('is_current')
                        ->label('Active')
                        ->default(true),
                ])),
        ])
        ->recordActions([
            EditAction::make(),
            DetachAction::make(),
        ]);
}
}