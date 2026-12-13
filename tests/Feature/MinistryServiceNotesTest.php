<?php

namespace Tests\Feature;

use App\Models\Member;
use App\Models\Ministry;
use App\Models\MinistryServiceNote;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MinistryServiceNotesTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_member_can_record_ministry_notes_only_for_a_joined_ministry(): void
    {
        $member = $this->member('ministry-notes@example.com', '0241111111');
        $joinedMinistry = Ministry::create(['name' => 'Choir']);
        $otherMinistry = Ministry::create(['name' => 'Lectors']);
        $member->ministries()->attach($joinedMinistry->id, ['is_current' => true]);

        $this->actingAs($member, 'member')
            ->post(route('member.ministry-notes.store'), [
                'ministry_id' => $joinedMinistry->id,
                'position_held' => 'Choir Leader',
                'date_started' => '2025-01-01',
                'date_ended' => '2025-12-31',
                'achievements' => 'Organised the parish music programme.',
            ])
            ->assertRedirect(route('member.ministry-notes.index'))
            ->assertSessionHas('success');

        $note = MinistryServiceNote::query()->firstOrFail();
        $this->assertSame($member->id, $note->member_id);
        $this->assertSame($joinedMinistry->id, $note->ministry_id);

        $this->actingAs($member, 'member')
            ->post(route('member.ministry-notes.store'), [
                'ministry_id' => $otherMinistry->id,
                'position_held' => 'Reader',
                'date_started' => '2025-01-01',
                'achievements' => 'This must not be stored.',
            ])
            ->assertSessionHasErrors('ministry_id');

        $this->actingAs($member, 'member')
            ->get(route('member.ministry-notes.index'))
            ->assertOk()
            ->assertSee('Choir')
            ->assertSee('Organised the parish music programme.');

        $otherMember = $this->member('other-member@example.com', '0242222222');

        $this->actingAs($otherMember, 'member')
            ->get(route('member.ministry-notes.edit', $note))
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
