<?php

namespace App\Filament\Resources\DonationAccounts\Tables;

use App\Models\DonationAccount;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class DonationAccountsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('sort_order')
                    ->label('Order')
                    ->sortable(),
                TextColumn::make('title')
                    ->searchable(),
                TextColumn::make('theme')
                    ->label('Design')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => DonationAccount::THEMES[$state] ?? ucfirst($state)),
                TextColumn::make('payment_details')
                    ->label('Payment details')
                    ->getStateUsing(fn (DonationAccount $record): string => collect($record->payment_details ?? [])
                        ->map(fn (string $value, string $label): string => "{$label}: {$value}")
                        ->join(' | '))
                    ->wrap(),
                IconColumn::make('is_active')
                    ->label('Visible')
                    ->boolean(),
            ])
            ->filters([
                SelectFilter::make('theme')
                    ->label('Card design')
                    ->options(DonationAccount::THEMES),
            ])
            ->defaultSort('sort_order')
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
