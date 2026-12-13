<?php

namespace App\Filament\Resources\Societies\Tables;

use App\Models\Society;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class SocietiesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('category')
                    ->label('Type')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => Society::CATEGORIES[$state] ?? ucfirst($state)),
                TextColumn::make('description')
                    ->limit(50),
                // Shows a live count of members currently in each society
                TextColumn::make('members_count')
                    ->label('Members')
                    ->counts('members'),
            ])
            ->filters([
                SelectFilter::make('category')
                    ->label('Society type')
                    ->options(Society::CATEGORIES),
            ])
            ->defaultSort('name')
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
