<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class StaffAccountManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_admin_can_open_the_staff_account_management_screen(): void
    {
        $admin = User::create([
            'name' => 'System Administrator',
            'email' => 'admin@example.com',
            'password' => 'secure-admin-password',
        ]);
        $admin->assignRole(Role::findOrCreate('Admin', 'web'));
        Role::findOrCreate('Pastor', 'web');
        Role::findOrCreate('Staff', 'web');

        $this->actingAs($admin)
            ->get('/admin/staff-accounts')
            ->assertOk()
            ->assertSee('Staff Accounts');

        $this->actingAs($admin)
            ->get('/admin/staff-accounts/create')
            ->assertOk()
            ->assertSee('System Role');
    }

    public function test_a_staff_user_cannot_manage_staff_accounts(): void
    {
        $staff = User::create([
            'name' => 'Parish Staff',
            'email' => 'staff@example.com',
            'password' => 'secure-staff-password',
        ]);
        $staff->assignRole(Role::findOrCreate('Staff', 'web'));

        $this->actingAs($staff)
            ->get('/admin/staff-accounts')
            ->assertForbidden();
    }
}
