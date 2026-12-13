<?php

namespace Tests\Feature;

use App\Models\Member;
use App\Models\User;
use App\Notifications\WelcomeMemberNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class MemberRegistrationReviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_is_active_immediately_and_is_placed_in_staff_review(): void
    {
        Notification::fake();

        $response = $this->post(route('member.register'), $this->registrationData([
            'email' => 'new.member@example.com',
            'phone' => '024 123 4567',
        ]));

        $response->assertRedirect(route('member.login'));
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('members', [
            'email' => 'new.member@example.com',
            'phone' => '+233241234567',
            'phone_normalized' => '+233241234567',
            'membership_status' => 'member',
            'scc' => 'olqp',
            'parish_id' => 'OLQP-'.now()->year.'-0001',
            'global_member_id' => 'MEM-'.now()->year.'-000001',
            'needs_review' => true,
        ]);
        Notification::assertSentTo(
            Member::where('email', 'new.member@example.com')->firstOrFail(),
            WelcomeMemberNotification::class,
        );
    }

    public function test_registration_accepts_and_normalizes_foreign_phone_numbers(): void
    {
        Notification::fake();

        $response = $this->post(route('member.register'), $this->registrationData([
            'email' => 'foreign.member@example.com',
            'phone' => '0044 7700 900123',
            'alternative_phone' => '+1 (202) 555-0188',
        ]));

        $response->assertRedirect(route('member.login'));
        $this->assertDatabaseHas('members', [
            'email' => 'foreign.member@example.com',
            'phone_normalized' => '+447700900123',
            'alternative_phone_normalized' => '+12025550188',
        ]);
    }

    public function test_registration_rejects_a_number_already_used_in_another_contact_field(): void
    {
        Member::create([
            'first_name' => 'Existing',
            'surname' => 'Member',
            'email' => 'existing@example.com',
            'phone' => '+447700900123',
            'password' => 'password-for-existing-member',
        ]);

        $response = $this->from(route('member.register'))->post(route('member.register'), $this->registrationData([
            'email' => 'duplicate.member@example.com',
            'phone' => '0044 7700 900123',
        ]));

        $response->assertRedirect(route('member.register'));
        $response->assertSessionHasErrors('phone');
        $this->assertDatabaseMissing('members', ['email' => 'duplicate.member@example.com']);
    }

    public function test_staff_can_open_the_member_review_queue(): void
    {
        $member = Member::create([
            'first_name' => 'To Review',
            'surname' => 'Member',
            'email' => 'review@example.com',
            'phone' => '0241111111',
            'password' => 'password-for-review-member',
            'needs_review' => true,
        ]);
        $staff = User::create([
            'name' => 'Parish Staff',
            'email' => 'staff@example.com',
            'password' => 'staff-password',
        ]);
        Role::findOrCreate('Staff', 'web');
        $staff->assignRole('Staff');

        $this->actingAs($staff)
            ->get('/admin/members')
            ->assertOk()
            ->assertSee($member->parish_id)
            ->assertSee('Needs review');

        $this->actingAs($staff)
            ->get("/admin/members/{$member->id}/edit")
            ->assertOk()
            ->assertSee('Mark Reviewed');
    }

    /**
     * @return array<string, mixed>
     */
    private function registrationData(array $overrides = []): array
    {
        return array_merge([
            'first_name' => 'New',
            'surname' => 'Member',
            'email' => 'member@example.com',
            'phone' => '0240000000',
            'scc' => 'olqp',
            'password' => 'password-for-new-member',
            'password_confirmation' => 'password-for-new-member',
        ], $overrides);
    }
}
