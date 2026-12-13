<?php

namespace App\Filament\Resources\SupportTickets\RelationManagers;

use Filament\Actions\CreateAction;
use Filament\Forms\Components\Textarea;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class RepliesRelationManager extends RelationManager
{
    protected static string $relationship = 'replies';

    protected static ?string $title = 'Replies';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Textarea::make('message')
                ->label('Reply to member')
                ->rows(6)
                ->required()
                ->maxLength(3000),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('sender_type')
                    ->label('From')
                    ->formatStateUsing(fn (string $state): string => $state === 'admin' ? 'Parish staff' : 'Member')
                    ->badge()
                    ->color(fn (string $state): string => $state === 'admin' ? 'success' : 'info'),
                TextColumn::make('message')
                    ->wrap(),
                TextColumn::make('created_at')
                    ->label('Sent')
                    ->dateTime()
                    ->sortable(),
            ])
            ->defaultSort('created_at')
            ->headerActions([
                CreateAction::make()
                    ->label('Reply to member')
                    ->createAnother(false)
                    ->mutateDataUsing(fn (array $data): array => [
                        ...$data,
                        'sender_type' => 'admin',
                        'user_id' => auth()->id(),
                    ])
                    ->after(function (): void {
                        $this->getOwnerRecord()->update([
                            'status' => 'in_progress',
                            'last_reply_at' => now(),
                            'closed_at' => null,
                        ]);
                    }),
            ]);
    }
}
