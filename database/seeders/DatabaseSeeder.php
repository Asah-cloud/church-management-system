<?php

namespace App\Models;

use Filament\Models\Contracts\FilamentUser; // Lets Filament know this model can be checked for panel access
use Filament\Panel;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements FilamentUser
{
    use HasRoles, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Determines whether this user is allowed into a given Filament panel.
     * Only staff-facing roles get in — regular "Member" role is blocked,
     * since members will eventually get their own separate portal instead.
     */
    public function canAccessPanel(Panel $panel): bool
    {
        return $this->hasAnyRole(['Admin', 'Pastor', 'Staff']);
    }
}