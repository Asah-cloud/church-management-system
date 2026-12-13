<?php

namespace Tests\Feature;

use App\Models\Member;
use App\Models\Society;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ParishReportsTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_admin_can_view_the_parish_reports_page(): void
    {
        $admin = User::create([
            'name' => 'Reports Admin',
            'email' => 'reports-admin@example.com',
            'password' => 'password',
        ]);
        Role::findOrCreate('Admin', 'web');
        $admin->assignRole('Admin');

        $member = Member::create([
            'first_name' => 'Society',
            'surname' => 'Member',
            'email' => 'society-member@example.com',
            'phone' => '0241111111',
            'password' => 'member-password',
        ]);
        $society = Society::create(['name' => 'St. Peter Society']);
        $member->societies()->attach($society->id, ['is_current' => true]);

        $this->actingAs($admin)
            ->get('/admin/parish-reports')
            ->assertOk()
            ->assertSee('Total Parishioners')
            ->assertSee('St. Peter Society')
            ->assertSee('Download reports')
            ->assertSee('Asah Apex')
            ->assertSee('Where elite software architecture meets luxury design.');
    }
}
