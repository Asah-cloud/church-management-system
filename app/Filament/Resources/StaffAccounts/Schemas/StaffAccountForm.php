<?php

namespace App\Filament\Resources\StaffAccounts\Schemas;

use App\Models\Society;
use App\Models\User;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

/**
 * Defines the staff-account form. The acting user's assignable roles are used
 * here as a user-interface aid; the create/edit page also enforces the same
 * restriction on the server so a forged request cannot promote an account.
 */
class StaffAccountForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Staff Account')
                    ->description('Administrators manage operational staff accounts. Software Developers also manage protected technical access.')
                    ->columns(2)
                    ->components([
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('email')
                            ->email()
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                        TextInput::make('password')
                            ->password()
                            ->revealable()
                            ->required(fn (string $operation): bool => $operation === 'create')
                            ->minLength(8)
                            ->dehydrated(fn (?string $state): bool => filled($state))
                            ->helperText('Leave blank when editing to keep the current password.'),
                        Select::make('system_role')
                            ->label('System Role')
                            ->options(fn (): array => collect(auth()->user()?->assignableRoleNames() ?? [])
                                ->mapWithKeys(fn (string $role): array => [$role => $role])
                                ->all())
                            ->preload()
                            ->searchable()
                            ->required()
                            ->live()
                            ->dehydrated(false)
                            ->helperText('One role is assigned to each account. Only Software Developers can create another Software Developer account.'),
                        Select::make('assigned_society_id')
                            ->label('Assigned Society')
                            ->options(fn (): array => Society::query()
                                ->orderBy('name')
                                ->pluck('name', 'id')
                                ->all())
                            ->searchable()
                            ->preload()
                            ->visible(fn (Get $get): bool => $get('system_role') === User::ROLE_SOCIETY_SECRETARY)
                            ->required(fn (Get $get): bool => $get('system_role') === User::ROLE_SOCIETY_SECRETARY)
                            ->helperText('This secretary will only see members and service notes for this society.'),
                    ]),
            ]);
    }
}
