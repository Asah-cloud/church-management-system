<?php

namespace Tests\Feature;

use App\Models\Donation;
use App\Models\Member;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class DonationReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_admin_can_view_the_donation_report_on_the_donations_page(): void
    {
        $admin = User::create([
            'name' => 'Donations Admin',
            'email' => 'donations-admin@example.com',
            'password' => 'secure-admin-password',
        ]);
        $admin->assignRole(Role::findOrCreate('Admin', 'web'));

        $member = Member::create([
            'first_name' => 'Giving',
            'surname' => 'Member',
            'email' => 'giving-member@example.com',
            'phone' => '0241234567',
            'password' => 'member-password',
        ]);

        Donation::create([
            'member_id' => $member->id,
            'category' => 'harvest',
            'amount' => 250,
            'payment_method' => 'mobile_money',
            'date' => now(),
        ]);
        Donation::create([
            'donor_name' => 'Walk-in Donor',
            'category' => 'thanksgiving',
            'amount' => 100,
            'payment_method' => 'cash',
            'date' => now(),
        ]);
        Donation::create([
            'member_id' => $member->id,
            'category' => 'youth_harvest',
            'amount' => 1000,
            'payment_method' => 'mobile_money',
            'date' => now(),
        ]);

        $this->actingAs($admin)
            ->get('/admin/donations')
            ->assertOk()
            ->assertSee('Donations report')
            ->assertSee('Download PDF')
            ->assertSee('Total received')
            ->assertSee('Giving by category')
            ->assertSee('Giving by payment method');

        $this->actingAs($admin)
            ->get(route('admin.reports.donations.download', [
                'from' => now()->startOfMonth()->toDateString(),
                'until' => now()->endOfMonth()->toDateString(),
                'category' => 'harvest',
                'payment_method' => 'mobile_money',
            ]))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf')
            ->assertDownload('donations-report-'.now()->format('Y-m-d').'.pdf');
    }
}
