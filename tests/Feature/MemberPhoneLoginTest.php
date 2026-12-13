<?php

namespace Tests\Feature;

use App\Models\Member;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MemberPhoneLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_member_can_sign_in_with_a_ghana_phone_number_and_is_forced_to_change_a_temporary_password(): void
    {
        $member = Member::create([
            'first_name' => 'Imported',
            'surname' => 'Member',
            'phone' => '0241234567',
            'password' => 'TEMP-4821-PASS',
            'must_change_password' => true,
        ]);

        $this->post(route('member.login'), [
            'login' => '024 123 4567',
            'password' => 'TEMP-4821-PASS',
        ])->assertRedirect(route('member.password.change'));

        $this->assertAuthenticatedAs($member, 'member');
    }

    public function test_a_member_can_still_sign_in_with_an_email_address(): void
    {
        $member = Member::create([
            'first_name' => 'Email',
            'surname' => 'Member',
            'email' => 'member@example.com',
            'phone' => '0241234567',
            'password' => 'member-password',
        ]);

        $this->post(route('member.login'), [
            'login' => 'MEMBER@EXAMPLE.COM',
            'password' => 'member-password',
        ])->assertRedirect(route('member.dashboard'));

        $this->assertAuthenticatedAs($member, 'member');
    }
}
