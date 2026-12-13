<?php

namespace Tests\Feature;

use App\Models\Member;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class MemberProfilePreviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_member_can_preview_and_print_only_their_full_profile(): void
    {
        $member = $this->createMember();

        $this->actingAs($member, 'member')
            ->get(route('member.profile.preview'))
            ->assertOk()
            ->assertSee($member->full_name)
            ->assertSee($member->parish_id)
            ->assertSee('Print Profile')
            ->assertDontSee('Staff Review');
    }

    public function test_staff_can_preview_and_print_a_member_profile_from_the_admin_area(): void
    {
        $member = $this->createMember();
        $admin = User::create([
            'name' => 'Profile Admin',
            'email' => 'profile-admin@example.com',
            'password' => 'secure-admin-password',
        ]);
        $admin->assignRole(Role::findOrCreate('Admin', 'web'));

        $this->actingAs($admin)
            ->get(route('admin.members.preview', $member))
            ->assertOk()
            ->assertSee($member->full_name)
            ->assertSee('Staff Review')
            ->assertSee('Print Profile');
    }

    public function test_a_member_can_update_their_church_information_from_their_profile(): void
    {
        $member = $this->createMember();

        $this->actingAs($member, 'member')
            ->put(route('member.profile.update'), [
                'first_name' => $member->first_name,
                'other_name' => $member->other_name,
                'surname' => $member->surname,
                'email' => $member->email,
                'phone' => $member->phone,
                'scc' => 'ola',
                'mass_centre' => 'Main Church',
                'home_station' => 'Adenta',
                'church_marriage_status' => 'married_in_church',
                'date_of_marriage' => '2019-06-15',
                'is_baptized' => '1',
                'is_confirmed' => '1',
                'first_holy_communion' => '1',
                'father_name' => 'Manual Father',
                'mother_name' => 'Manual Mother',
            ])
            ->assertRedirect(route('member.profile.edit'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('members', [
            'id' => $member->id,
            'scc' => 'ola',
            'parish_id' => 'OLA-'.now()->year.'-0001',
            'mass_centre' => 'Main Church',
            'home_station' => 'Adenta',
            'church_marriage_status' => 'married_in_church',
            'is_baptized' => 1,
            'is_confirmed' => 1,
            'first_holy_communion' => 1,
            'date_of_marriage' => '2019-06-15 00:00:00',
            'father_name' => 'Manual Father',
            'mother_name' => 'Manual Mother',
            'needs_review' => 1,
        ]);
    }

    private function createMember(): Member
    {
        return Member::create([
            'first_name' => 'Profile',
            'surname' => 'Member',
            'email' => 'profile-member@example.com',
            'phone' => '0241234567',
            'password' => 'member-password',
            'membership_status' => 'member',
            'is_baptized' => true,
        ]);
    }
}
