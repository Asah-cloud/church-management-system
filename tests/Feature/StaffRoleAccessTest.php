<?php

namespace Tests\Feature;

use App\Models\Member;
use App\Models\Society;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class StaffRoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_six_staff_roles_are_available_and_can_access_the_panel(): void
    {
        foreach (User::PANEL_ROLES as $roleName) {
            $this->assertDatabaseHas('roles', [
                'name' => $roleName,
                'guard_name' => 'web',
            ]);

            $user = $this->staffUser($roleName);

            $this->assertTrue($user->canAccessPanel(Filament::getPanel('admin')));
        }
    }

    public function test_finance_person_can_access_donations_but_not_member_records_or_parish_reports(): void
    {
        $finance = $this->staffUser(User::ROLE_FINANCE);

        $this->actingAs($finance)->get('/admin/donations')->assertOk();
        $this->actingAs($finance)->get('/admin/donation-requests')->assertOk();
        $this->actingAs($finance)->get('/admin/members')->assertForbidden();
        $this->actingAs($finance)->get('/admin/parish-reports')->assertForbidden();
    }

    public function test_pastor_can_view_members_and_reports_but_cannot_edit_members_or_access_donations(): void
    {
        $member = $this->member();
        $pastor = $this->staffUser(User::ROLE_PASTOR);

        $this->actingAs($pastor)->get('/admin/members')->assertOk();
        $this->actingAs($pastor)->get("/admin/members/{$member->id}/view")->assertOk();
        $this->actingAs($pastor)->get("/admin/members/{$member->id}/edit")->assertForbidden();
        $this->actingAs($pastor)->get('/admin/parish-reports')->assertOk();
        $this->actingAs($pastor)->get('/admin/donations')->assertForbidden();
    }

    public function test_staff_can_update_members_but_cannot_open_financial_pages(): void
    {
        $member = $this->member();
        $staff = $this->staffUser(User::ROLE_STAFF);

        $this->actingAs($staff)->get('/admin/members')->assertOk();
        $this->actingAs($staff)->get("/admin/members/{$member->id}/edit")->assertOk();
        $this->actingAs($staff)->get('/admin/donations')->assertForbidden();
        $this->actingAs($staff)->get('/admin/staff-accounts')->assertForbidden();
    }

    public function test_society_secretary_sees_only_assigned_society_members_and_notes(): void
    {
        $assignedSociety = Society::create(['name' => 'Catholic Women Association', 'category' => 'general']);
        $otherSociety = Society::create(['name' => 'St. Vincent de Paul', 'category' => 'general']);
        $assignedMember = $this->member('assigned@example.com');
        $otherMember = $this->member('other@example.com');

        $assignedMember->societies()->attach($assignedSociety, ['is_current' => true]);
        $otherMember->societies()->attach($otherSociety, ['is_current' => true]);

        $secretary = $this->staffUser(User::ROLE_SOCIETY_SECRETARY, $assignedSociety->id);

        $this->actingAs($secretary)
            ->get('/admin/members')
            ->assertOk()
            ->assertSee($assignedMember->parish_id)
            ->assertDontSee($otherMember->parish_id);

        $this->actingAs($secretary)->get('/admin/society-service-notes')->assertOk();
        $this->actingAs($secretary)->get("/admin/members/{$assignedMember->id}/view")->assertForbidden();
        $this->actingAs($secretary)->get('/admin/donations')->assertForbidden();
    }

    public function test_only_software_developer_can_assign_the_software_developer_role(): void
    {
        $admin = $this->staffUser(User::ROLE_ADMIN);
        $developer = $this->staffUser(User::ROLE_SOFTWARE_DEVELOPER);

        $this->assertNotContains(User::ROLE_SOFTWARE_DEVELOPER, $admin->assignableRoleNames());
        $this->assertContains(User::ROLE_SOFTWARE_DEVELOPER, $developer->assignableRoleNames());
    }

    private function staffUser(string $role, ?int $assignedSocietyId = null): User
    {
        $user = User::create([
            'name' => $role.' User',
            'email' => str($role)->slug('-').'-'.fake()->unique()->numberBetween(1, 100000).'@example.com',
            'password' => 'secure-staff-password',
            'assigned_society_id' => $assignedSocietyId,
        ]);

        $user->assignRole(Role::findByName($role, 'web'));

        return $user;
    }

    private function member(?string $email = null): Member
    {
        return Member::create([
            'first_name' => 'Parish',
            'surname' => 'Member',
            'email' => $email ?? fake()->unique()->safeEmail(),
            'phone' => '024'.fake()->unique()->numerify('#######'),
            'password' => 'member-password',
            'scc' => 'olqp',
        ]);
    }
}
