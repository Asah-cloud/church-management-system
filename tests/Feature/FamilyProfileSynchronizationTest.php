<?php

namespace Tests\Feature;

use App\Models\FamilyLink;
use App\Models\Member;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FamilyProfileSynchronizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_adding_a_child_link_and_a_manual_child_updates_the_parent_profile(): void
    {
        $parent = $this->member('Parent', 'Member', 'parent@example.com', '0241111111');
        $registeredChild = $this->member('Registered', 'Child', 'child@example.com', '0242222222');

        $this->actingAs($parent, 'member')
            ->post(route('member.family.store'), [
                'invited_name' => $registeredChild->full_name,
                'invited_phone' => $registeredChild->phone,
                'relationship' => 'child',
            ])
            ->assertRedirect(route('member.family.index'));

        $parent->refresh();
        $this->assertSame(1, $parent->number_of_children);
        $this->assertSame($registeredChild->full_name, $parent->children_names);

        $this->actingAs($parent, 'member')
            ->post(route('member.family.dependents.store'), [
                'first_name' => 'Baby',
                'other_name' => 'Ama',
                'surname' => 'Member',
                'relationship' => 'child',
                'date_of_birth' => now()->subYear()->toDateString(),
                'gender' => 'female',
                'notes' => null,
            ])
            ->assertRedirect(route('member.family.index'));

        $parent->refresh();
        $this->assertSame(2, $parent->number_of_children);
        $this->assertSame("{$registeredChild->full_name}, Baby Ama Member", $parent->children_names);

        $this->actingAs($parent, 'member')
            ->get(route('member.family.index'))
            ->assertOk()
            ->assertSee('Family Connections')
            ->assertSee('Children')
            ->assertSee($registeredChild->full_name)
            ->assertSee('Baby Ama Member');
    }

    public function test_confirming_a_parent_link_places_the_inviting_member_in_the_confirmers_children_section(): void
    {
        $adultChild = $this->member('Adult', 'Child', 'adult-child@example.com', '0243333333');
        $parent = $this->member('Parent', 'Member', 'parent@example.com', '0244444444');

        $this->actingAs($adultChild, 'member')
            ->post(route('member.family.store'), [
                'invited_name' => $parent->full_name,
                'invited_phone' => $parent->phone,
                'relationship' => 'parent',
            ])
            ->assertRedirect(route('member.family.index'));

        $link = FamilyLink::query()->firstOrFail();

        $this->actingAs($parent, 'member')
            ->post(route('member.family.confirm', $link))
            ->assertRedirect(route('member.family.index'));

        $parent->refresh();
        $this->assertSame(1, $parent->number_of_children);
        $this->assertSame($adultChild->full_name, $parent->children_names);

        $this->actingAs($parent, 'member')
            ->get(route('member.family.index'))
            ->assertOk()
            ->assertSee('Children')
            ->assertSee($adultChild->full_name);
    }

    public function test_father_and_mother_links_fill_the_matching_profile_fields(): void
    {
        $member = $this->member('Child', 'Member', 'child@example.com', '0245555555');
        $father = $this->member('Father', 'Member', 'father@example.com', '0246666666');
        $mother = $this->member('Mother', 'Member', 'mother@example.com', '0247777777');

        $this->actingAs($member, 'member')
            ->post(route('member.family.store'), [
                'invited_name' => $father->full_name,
                'invited_phone' => $father->phone,
                'relationship' => 'father',
            ])
            ->assertRedirect(route('member.family.index'));

        $this->actingAs($member, 'member')
            ->post(route('member.family.store'), [
                'invited_name' => $mother->full_name,
                'invited_phone' => $mother->phone,
                'relationship' => 'mother',
            ])
            ->assertRedirect(route('member.family.index'));

        $member->refresh();
        $this->assertSame($father->full_name, $member->father_name);
        $this->assertSame($mother->full_name, $member->mother_name);

        $this->actingAs($member, 'member')
            ->get(route('member.family.index'))
            ->assertOk()
            ->assertSee('Parents &amp; Guardians', false)
            ->assertSee($father->full_name)
            ->assertSee($mother->full_name);
    }

    private function member(string $firstName, string $surname, string $email, string $phone): Member
    {
        return Member::create([
            'first_name' => $firstName,
            'surname' => $surname,
            'email' => $email,
            'phone' => $phone,
            'password' => 'member-password',
            'membership_status' => 'member',
        ]);
    }
}
