<?php

namespace Tests\Feature;

use App\Jobs\SendDonationPaymentConfirmation;
use App\Jobs\SendDonationPaymentRejection;
use App\Jobs\SendDonationRequestAlert;
use App\Models\Donation;
use App\Models\DonationAlertSetting;
use App\Models\DonationRequest;
use App\Models\Member;
use App\Models\User;
use App\Notifications\Channels\ArkeselSmsChannel;
use App\Services\DonationRequestReviewService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class DonationRequestWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_member_can_submit_a_donation_request_with_private_payment_proof(): void
    {
        Queue::fake();
        Storage::fake('local');

        $member = $this->member('giver@example.com', '0241111111');

        $this->actingAs($member, 'member')
            ->post(route('member.donations.requests.store'), [
                'category' => 'harvest',
                'amount' => '150.50',
                'payment_method' => 'mobile_money',
                'transaction_reference' => 'MOMO-12345',
                'payment_proof' => UploadedFile::fake()->create('momo-receipt.pdf', 100, 'application/pdf'),
                'notes' => 'Harvest payment from the family.',
            ])
            ->assertRedirect(route('member.donations.index'))
            ->assertSessionHas('success');

        $donationRequest = DonationRequest::query()->firstOrFail();

        $this->assertSame($member->id, $donationRequest->member_id);
        $this->assertSame(DonationRequest::STATUS_PENDING, $donationRequest->status);
        $this->assertSame('MOMO-12345', $donationRequest->transaction_reference);
        $this->assertNotNull($donationRequest->payment_proof_path);
        Storage::disk('local')->assertExists($donationRequest->payment_proof_path);
        Queue::assertPushed(SendDonationRequestAlert::class, fn (SendDonationRequestAlert $job): bool => $job->donationRequestId === $donationRequest->id);

        $this->actingAs($member, 'member')
            ->get(route('member.donations.index'))
            ->assertOk()
            ->assertSee('Payment Requests')
            ->assertSee('Pending verification')
            ->assertSee('Total Confirmed Giving');
    }

    public function test_an_admin_can_confirm_or_reject_requests_and_only_confirmation_creates_a_donation(): void
    {
        Queue::fake();

        $admin = $this->admin();
        $member = $this->member('confirm-giver@example.com', '0242222222');
        $request = DonationRequest::create([
            'member_id' => $member->id,
            'category' => 'thanksgiving',
            'amount' => 300,
            'payment_method' => 'bank_transfer',
            'transaction_reference' => 'BANK-67890',
            'status' => DonationRequest::STATUS_PENDING,
        ]);

        $donation = app(DonationRequestReviewService::class)->approve(
            $request,
            $admin,
            '2026-07-22',
            'Confirmed against the parish bank statement.',
        );

        $request->refresh();
        $this->assertSame(DonationRequest::STATUS_APPROVED, $request->status);
        $this->assertSame($donation->id, $request->donation_id);
        $this->assertSame($member->id, $donation->member_id);
        $this->assertSame('thanksgiving', $donation->category);
        $this->assertNotEmpty($donation->receipt_number);
        Queue::assertPushed(SendDonationPaymentConfirmation::class, fn (SendDonationPaymentConfirmation $job): bool => $job->donationRequestId === $request->id);

        $rejected = DonationRequest::create([
            'member_id' => $member->id,
            'category' => 'welfare',
            'amount' => 50,
            'payment_method' => 'mobile_money',
            'transaction_reference' => 'MOMO-REJECTED',
            'status' => DonationRequest::STATUS_PENDING,
        ]);

        app(DonationRequestReviewService::class)->reject($rejected, $admin, 'No matching payment was found.');

        $this->assertDatabaseHas('donation_requests', [
            'id' => $rejected->id,
            'status' => DonationRequest::STATUS_REJECTED,
        ]);
        Queue::assertPushed(SendDonationPaymentRejection::class, fn (SendDonationPaymentRejection $job): bool => $job->donationRequestId === $rejected->id);
        $this->assertSame(1, Donation::query()->count());

        $this->actingAs($admin)
            ->get('/admin/donation-requests')
            ->assertOk()
            ->assertSee('Donation Requests')
            ->assertSee('Pending verification');
    }

    public function test_a_donor_receives_an_sms_after_a_payment_is_confirmed(): void
    {
        Queue::fake();
        config(['services.arkesel.api_key' => 'test-key']);
        Http::fake([
            'https://sms.arkesel.com/sms/api*' => Http::response('accepted', 200),
        ]);

        $admin = $this->admin();
        $member = $this->member('confirmed-sms@example.com', '0246666666');
        $request = DonationRequest::create([
            'member_id' => $member->id,
            'category' => 'harvest',
            'amount' => 125,
            'payment_method' => 'mobile_money',
            'transaction_reference' => 'MOMO-CONFIRMED-1',
            'status' => DonationRequest::STATUS_PENDING,
        ]);

        app(DonationRequestReviewService::class)->approve(
            $request,
            $admin,
            '2026-07-26',
            'Payment received in the parish MoMo account.',
        );

        (new SendDonationPaymentConfirmation($request->id))->handle(app(ArkeselSmsChannel::class));

        Http::assertSent(function ($httpRequest): bool {
            return str_contains((string) $httpRequest->data()['sms'], 'Receipt: RCT-')
                && str_contains((string) $httpRequest->data()['sms'], 'Payment received in the parish MoMo account.');
        });
    }

    public function test_a_donor_receives_an_sms_when_a_payment_cannot_be_confirmed(): void
    {
        Queue::fake();
        config(['services.arkesel.api_key' => 'test-key']);
        Http::fake([
            'https://sms.arkesel.com/sms/api*' => Http::response('accepted', 200),
        ]);

        $admin = $this->admin();
        $member = $this->member('rejected-sms@example.com', '0247777777');
        $request = DonationRequest::create([
            'member_id' => $member->id,
            'category' => 'harvest',
            'amount' => 125,
            'payment_method' => 'mobile_money',
            'transaction_reference' => 'MOMO-NOT-CONFIRMED-1',
            'status' => DonationRequest::STATUS_PENDING,
        ]);

        app(DonationRequestReviewService::class)->reject(
            $request,
            $admin,
            'No matching payment was found in the parish MoMo account.',
        );

        (new SendDonationPaymentRejection($request->id))->handle(app(ArkeselSmsChannel::class));

        Http::assertSent(function ($httpRequest): bool {
            return str_contains((string) $httpRequest->data()['sms'], 'could not be confirmed')
                && str_contains((string) $httpRequest->data()['sms'], 'No matching payment was found in the parish MoMo account.');
        });
    }

    public function test_the_configured_finance_phone_receives_a_donation_request_sms_alert(): void
    {
        config([
            'services.arkesel.api_key' => 'test-key',
            'services.arkesel.donation_alert_phone' => '0245555555',
        ]);
        Http::fake([
            'https://sms.arkesel.com/sms/api*' => Http::response('accepted', 200),
        ]);

        $member = $this->member('sms-giver@example.com', '0244444444');
        DonationAlertSetting::current()->update(['donation_alert_phone' => '0243333333']);
        $request = DonationRequest::create([
            'member_id' => $member->id,
            'category' => 'building_fund',
            'amount' => 100,
            'payment_method' => 'mobile_money',
            'transaction_reference' => 'MOMO-SMS-1',
            'status' => DonationRequest::STATUS_PENDING,
        ]);

        (new SendDonationRequestAlert($request->id))->handle(app(ArkeselSmsChannel::class));

        Http::assertSentCount(1);
    }

    public function test_an_admin_can_open_the_donation_alert_settings_page(): void
    {
        $admin = $this->admin();
        DonationAlertSetting::current()->update(['donation_alert_phone' => '0243333333']);

        $this->actingAs($admin)
            ->get('/admin/donation-alert-settings')
            ->assertOk()
            ->assertSee('Donation Alert Settings')
            ->assertSee('0243333333');
    }

    private function member(string $email, string $phone): Member
    {
        return Member::create([
            'first_name' => 'Giving',
            'surname' => 'Member',
            'email' => $email,
            'phone' => $phone,
            'password' => 'member-password',
            'membership_status' => 'member',
        ]);
    }

    private function admin(): User
    {
        $admin = User::create([
            'name' => 'Finance Admin',
            'email' => 'finance-admin@example.com',
            'password' => 'admin-password',
        ]);
        $admin->assignRole(Role::findOrCreate('Admin', 'web'));

        return $admin;
    }
}
