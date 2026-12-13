<?php

namespace Tests\Feature;

use App\Models\BirthdayWish;
use App\Models\Member;
use App\Notifications\BirthdayWishNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class BirthdayWishesTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_sends_a_birthday_sms_once_per_member_each_year(): void
    {
        config(['services.arkesel.api_key' => 'test-key']);
        Notification::fake();

        $celebrant = $this->createMember('celebrant@example.com', '2000-07-17');
        $anotherCelebrant = $this->createMember('another@example.com', '1995-07-17');
        $nonCelebrant = $this->createMember('other@example.com', '1990-07-18');

        $this->artisan('members:send-birthday-wishes', ['--date' => '2026-07-17'])
            ->assertSuccessful();

        Notification::assertSentTo($celebrant, BirthdayWishNotification::class);
        Notification::assertSentTo($anotherCelebrant, BirthdayWishNotification::class);
        Notification::assertNotSentTo($nonCelebrant, BirthdayWishNotification::class);
        $this->assertSame(2, BirthdayWish::query()->count());

        $this->artisan('members:send-birthday-wishes', ['--date' => '2026-07-17'])
            ->assertSuccessful();

        Notification::assertSentToTimes($celebrant, BirthdayWishNotification::class, 1);
        Notification::assertSentToTimes($anotherCelebrant, BirthdayWishNotification::class, 1);
        $this->assertSame(2, BirthdayWish::query()->count());
    }

    private function createMember(string $email, string $dateOfBirth): Member
    {
        return Member::create([
            'first_name' => 'Test',
            'surname' => 'Member',
            'email' => $email,
            'phone' => '0240000000',
            'date_of_birth' => $dateOfBirth,
            'password' => 'password',
            'membership_status' => 'member',
        ]);
    }
}
