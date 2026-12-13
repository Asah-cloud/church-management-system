<?php

namespace Tests\Feature;

use App\Models\DonationAccount;
use App\Models\Member;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class DonationAccountCardsTest extends TestCase
{
    use RefreshDatabase;

    public function test_members_can_see_active_donation_account_cards(): void
    {
        $member = Member::create([
            'first_name' => 'Giving',
            'surname' => 'Member',
            'email' => 'giving-member@example.com',
            'phone' => '0241234567',
            'password' => 'member-password',
        ]);
        DonationAccount::create([
            'title' => 'Hidden Account',
            'payment_details' => ['MoMo' => '000 000 0000'],
            'theme' => 'navy',
            'is_active' => false,
        ]);

        $this->actingAs($member, 'member')
            ->get(route('member.donations.index'))
            ->assertOk()
            ->assertSee('Queen of Peace Catholic Church Madina')
            ->assertSee('059 582 0302')
            ->assertSee('020 321 4735')
            ->assertSee('Queen of Peace Parish Youth')
            ->assertSee('053 882 9187')
            ->assertSee('Sarah Obeng / Queen of Peace Parish Youth')
            ->assertDontSee('Hidden Account');
    }

    public function test_an_admin_can_manage_donation_account_cards(): void
    {
        $admin = User::create([
            'name' => 'Giving Admin',
            'email' => 'giving-admin@example.com',
            'password' => 'admin-password',
        ]);
        $admin->assignRole(Role::findOrCreate('Admin', 'web'));

        $this->actingAs($admin)
            ->get('/admin/donation-accounts')
            ->assertOk()
            ->assertSee('Donation Account Cards')
            ->assertSee('Queen of Peace Catholic Church Madina')
            ->assertSee('Queen of Peace Parish Youth');
    }
}
