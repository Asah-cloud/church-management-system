<?php

namespace Tests\Feature;

use App\Models\Member;
use App\Models\MemberPasswordResetCode;
use App\Notifications\PasswordResetCodeNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class MemberPasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_member_can_request_a_password_reset_code_by_sms(): void
    {
        Notification::fake();

        $member = $this->createMember();

        $response = $this->post(route('member.password.sms'), [
            'email' => $member->email,
        ]);

        $response->assertRedirect(route('member.password.reset', ['email' => $member->email]));
        $this->assertDatabaseHas('member_password_reset_codes', [
            'email' => $member->email,
            'attempts' => 0,
        ]);
        Notification::assertSentTo($member, PasswordResetCodeNotification::class);
    }

    public function test_member_can_reset_their_password_with_a_valid_sms_code(): void
    {
        $member = $this->createMember();

        MemberPasswordResetCode::create([
            'email' => $member->email,
            'code' => Hash::make('123456'),
            'expires_at' => now()->addMinutes(15),
        ]);

        $response = $this->post(route('member.password.update'), [
            'email' => $member->email,
            'code' => '123456',
            'password' => 'new-secure-password',
            'password_confirmation' => 'new-secure-password',
        ]);

        $response->assertRedirect(route('member.login'));
        $this->assertTrue(Hash::check('new-secure-password', $member->fresh()->password));
        $this->assertFalse((bool) $member->fresh()->must_change_password);
        $this->assertDatabaseMissing('member_password_reset_codes', [
            'email' => $member->email,
        ]);
    }

    public function test_member_with_a_temporary_password_cannot_bypass_the_change_password_page(): void
    {
        $member = $this->createMember([
            'must_change_password' => true,
        ]);

        $response = $this->actingAs($member, 'member')->get(route('member.dashboard'));

        $response->assertRedirect(route('member.password.change'));
    }

    private function createMember(array $attributes = []): Member
    {
        return Member::create(array_merge([
            'first_name' => 'Test',
            'surname' => 'Member',
            'email' => 'member@example.com',
            'phone' => '0240000000',
            'password' => 'current-password',
            'membership_status' => 'member',
        ], $attributes));
    }
}
