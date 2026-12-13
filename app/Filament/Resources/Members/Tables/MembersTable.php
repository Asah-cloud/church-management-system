<?php

namespace App\Filament\Resources\Members\Tables;

use App\Models\Member;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class MembersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('photo')
                    ->label('')
                    ->disk('public')
                    ->circular(),
                TextColumn::make('parish_id')
                    ->label('Parish ID')
                    ->searchable(),
                TextColumn::make('global_member_id')
                    ->label('System ID')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('first_name')
                    ->searchable(),
                TextColumn::make('surname')
                    ->searchable(),
                TextColumn::make('phone')
                    ->searchable(),
                TextColumn::make('email')
                    ->label('Email address')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('occupation')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('membership_status')
                    ->badge()
                    ->colors([
                        'gray' => 'visitor',
                        'warning' => 'new_convert',
                        'success' => 'member',
                        'danger' => 'inactive',
                    ])
                    ->searchable(),
                TextColumn::make('needs_review')
                    ->label('Staff Review')
                    ->badge()
                    ->formatStateUsing(fn (bool $state): string => $state ? 'Needs review' : 'Reviewed')
                    ->color(fn (bool $state): string => $state ? 'warning' : 'success')
                    ->sortable(),
                TextColumn::make('join_date')
                    ->date()
                    ->sortable(),
                TextColumn::make('date_of_birth')
                    ->date()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('membership_status')
                    ->options([
                        'visitor' => 'Visitor',
                        'new_convert' => 'New Convert',
                        'member' => 'Member',
                        'inactive' => 'Inactive',
                    ]),
                SelectFilter::make('scc')
                    ->label('Small Christian Community')
                    ->options(Member::SCC_OPTIONS),
                TernaryFilter::make('needs_review')
                    ->label('Staff review')
                    ->placeholder('All records')
                    ->trueLabel('Needs review')
                    ->falseLabel('Reviewed'),
            ])
            ->defaultSort('surname')
            ->recordActions([
                Action::make('previewProfile')
                    ->label('Preview / Print')
                    ->icon('heroicon-o-eye')
                    ->color('gray')
                    ->url(fn (Member $record): string => route('admin.members.preview', $record))
                    ->openUrlInNewTab()
                    ->visible(fn (Member $record): bool => auth()->user()?->canViewMember($record) ?? false),
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
