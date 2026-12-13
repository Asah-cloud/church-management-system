<?php

namespace Tests\Feature;

use App\Models\FamilyLink;
use App\Models\Member;
use App\Notifications\WelcomeMemberNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class FamilyLinkingTest extends TestCase
{
    use RefreshDatabase;

    public function test_family_links_match_ghana_local_phone_numbers_and_require_confirmation(): void
    {
        $head = $this->member('head@example.com', '0241111111');
        $invitee = $this->member('invitee@example.com', '0242222222');

        $this->actingAs($head, 'member')
            ->post(route('member.family.store'), [
                'invited_name' => $invitee->full_name,
                'invited_phone' => '024 222 2222',
                'relationship' => 'child',
            ])
            ->assertRedirect(route('member.family.index'))
            ->assertSessionHas('success');

        $link = FamilyLink::query()->firstOrFail();
        $this->assertSame('+233242222222', $link->invited_phone);
        $this->assertSame($invitee->id, $link->related_member_id);
        $this->assertFalse($link->confirmed_by_invitee);

        $this->actingAs($invitee, 'member')
            ->post(route('member.family.confirm', $link))
            ->assertRedirect(route('member.family.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('family_links', [
            'id' => $link->id,
            'related_member_id' => $invitee->id,
            'confirmed_by_invitee' => true,
        ]);
    }

    public function test_registration_attaches_a_previously_added_family_invitation(): void
    {
        Notification::fake();

        $head = $this->member('head@example.com', '0241111111');
        $link = FamilyLink::create([
            'head_member_id' => $head->id,
            'invited_name' => 'Future Member',
            'invited_phone' => '+233243333333',
            'relationship' => 'sibling',
        ]);

        $this->post(route('member.register'), [
            'first_name' => 'Future',
            'surname' => 'Member',
            'email' => 'future@example.com',
            'phone' => '0243333333',
            'scc' => 'olqp',
            'password' => 'member-password',
            'password_confirmation' => 'member-password',
        ])->assertRedirect(route('member.login'));

        $invitee = Member::query()->where('email', 'future@example.com')->firstOrFail();
        $this->assertDatabaseHas('family_links', [
            'id' => $link->id,
            'related_member_id' => $invitee->id,
            'confirmed_by_invitee' => false,
        ]);
        Notification::assertSentTo($invitee, WelcomeMemberNotification::class);
    }

    private function member(string $email, string $phone): Member
    {
        return Member::create([
            'first_name' => 'Family',
            'surname' => 'Member',
            'email' => $email,
            'phone' => $phone,
            'password' => 'member-password',
            'membership_status' => 'member',
        ]);
    }
}
