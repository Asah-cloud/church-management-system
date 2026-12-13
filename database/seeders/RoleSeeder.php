<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            'Software Developer',
            'Admin',
            'Pastor',
            'Finance Person',
            'Society Secretary',
            'Staff',
        ] as $role) {
            Role::findOrCreate($role, 'web');
        }
    }
}
