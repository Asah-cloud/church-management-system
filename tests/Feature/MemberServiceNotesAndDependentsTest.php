<?php

namespace Tests\Feature;

use App\Models\FamilyDependent;
use App\Models\Member;
use App\Models\Society;
use App\Models\SocietyServiceNote;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MemberServiceNotesAndDependentsTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_member_can_record_service_notes_only_for_a_joined_society(): void
    {
        $member = $this->member('notes@example.com', '0241111111');
        $joinedSociety = Society::create(['name' => 'Catholic Youth Organisation']);
        $otherSociety = Society::create(['name' => 'Legion of Mary']);
        $member->societies()->attach($joinedSociety->id, ['is_current' => true]);

        $this->actingAs($member, 'member')
            ->post(route('member.society-notes.store'), [
                'society_id' => $joinedSociety->id,
                'position_held' => 'Secretary',
                'date_started' => '2025-01-01',
                'date_ended' => '2025-12-31',
                'achievements' => 'Coordinated the youth outreach programme.',
            ])
            ->assertRedirect(route('member.society-notes.index'))
            ->assertSessionHas('success');

        $note = SocietyServiceNote::query()->firstOrFail();
        $this->assertSame($member->id, $note->member_id);
        $this->assertSame($joinedSociety->id, $note->society_id);

        $this->actingAs($member, 'member')
            ->post(route('member.society-notes.store'), [
                'society_id' => $otherSociety->id,
                'position_held' => 'Member',
                'date_started' => '2025-01-01',
                'achievements' => 'This must not be stored.',
            ])
            ->assertSessionHasErrors('society_id');

        $this->actingAs($member, 'member')
            ->get(route('member.society-notes.index'))
            ->assertOk()
            ->assertSee('Catholic Youth Organisation')
            ->assertSee('Coordinated the youth outreach programme.');
    }

    public function test_a_member_can_manage_a_child_or_dependent_without_a_phone_or_account(): void
    {
        $parent = $this->member('parent@example.com', '0242222222');

        $this->actingAs($parent, 'member')
            ->post(route('member.family.dependents.store'), [
                'first_name' => 'Ama',
                'other_name' => 'Serwaa',
                'surname' => 'Asante',
                'relationship' => 'child',
                'date_of_birth' => '2026-07-01',
                'gender' => 'female',
                'notes' => 'Newborn child.',
            ])
            ->assertRedirect(route('member.family.index'))
            ->assertSessionHas('success');

        $dependent = FamilyDependent::query()->firstOrFail();
        $this->assertSame($parent->id, $dependent->parent_member_id);
        $this->assertSame('Ama Serwaa Asante', $dependent->full_name);

        $this->actingAs($parent, 'member')
            ->get(route('member.family.index'))
            ->assertOk()
            ->assertSee('Ama Serwaa Asante')
            ->assertSee('No phone or login needed');

        $this->actingAs($parent, 'member')
            ->put(route('member.family.dependents.update', $dependent), [
                'first_name' => 'Ama',
                'other_name' => 'Serwaa',
                'surname' => 'Asante',
                'relationship' => 'child',
                'date_of_birth' => '2026-07-01',
                'gender' => 'female',
                'notes' => 'Birth record updated.',
            ])
            ->assertRedirect(route('member.family.index'));

        $this->assertDatabaseHas('family_dependents', [
            'id' => $dependent->id,
            'notes' => 'Birth record updated.',
        ]);

        $otherMember = $this->member('other-parent@example.com', '0243333333');

        $this->actingAs($otherMember, 'member')
            ->delete(route('member.family.dependents.destroy', $dependent))
            ->assertForbidden();
    }

    private function member(string $email, string $phone): Member
    {
        return Member::create([
            'first_name' => 'Test',
            'surname' => 'Member',
            'email' => $email,
            'phone' => $phone,
            'password' => 'member-password',
            'membership_status' => 'member',
        ]);
    }
}
