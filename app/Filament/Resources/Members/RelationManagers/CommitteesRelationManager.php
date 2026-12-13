<?php

namespace App\Filament\Resources\Members\RelationManagers;

use App\Models\Committee;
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

class CommitteesRelationManager extends RelationManager
{
    protected static string $relationship = 'committees';

    protected static ?string $recordTitleAttribute = 'name';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                DatePicker::make('date_started'),

                DatePicker::make('date_ended')
                    ->helperText('Leave blank if they are still currently on this committee.'),

                Toggle::make('is_current')
                    ->label('Currently on this committee')
                    ->default(true),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name'),
                TextColumn::make('pivot.date_started')
                    ->label('Started')
                    ->date(),
                TextColumn::make('pivot.date_ended')
                    ->label('Ended')
                    ->date()
                    ->placeholder('—'),
                IconColumn::make('pivot.is_current')
                    ->label('Current')
                    ->boolean(),
            ])
            ->headerActions([
                AttachAction::make()
                    ->schema(fn (Schema $schema) => $schema->components([
                        Select::make('recordId')
                            ->label('Committee')
                            ->options(fn () => Committee::pluck('name', 'id'))
                            ->searchable()
                            ->required(),
                        DatePicker::make('date_started'),
                        DatePicker::make('date_ended'),
                        Toggle::make('is_current')->default(true),
                    ])),
            ])
            ->recordActions([
                EditAction::make(),
                DetachAction::make(),
            ]);
    }
}