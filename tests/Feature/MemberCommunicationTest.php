<?php

namespace Tests\Feature;

use App\Jobs\SendSmsBroadcastRecipient;
use App\Models\Announcement;
use App\Models\Committee;
use App\Models\Member;
use App\Models\MemberFeedback;
use App\Models\Ministry;
use App\Models\SmsBroadcast;
use App\Models\Society;
use App\Models\SupportTicket;
use App\Models\User;
use App\Services\SmsAnnouncementService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class MemberCommunicationTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_member_can_send_feedback_and_a_private_message_to_staff(): void
    {
        $member = $this->member('member@example.com', '0241111111');

        $this->actingAs($member, 'member')
            ->post(route('member.feedback.store'), [
                'category' => 'suggestion',
                'rating' => 5,
                'subject' => 'Useful portal idea',
                'message' => 'Please add a calendar for parish events.',
            ])
            ->assertRedirect(route('member.feedback.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('member_feedback', [
            'member_id' => $member->id,
            'category' => 'suggestion',
            'status' => 'new',
            'subject' => 'Useful portal idea',
        ]);

        $this->actingAs($member, 'member')
            ->post(route('member.support.store'), [
                'subject' => 'Need help with my profile',
                'message' => 'Please help me correct my address.',
            ])
            ->assertRedirect();

        $ticket = SupportTicket::query()->where('member_id', $member->id)->firstOrFail();
        $this->assertSame('open', $ticket->status);
        $this->assertSame('Please help me correct my address.', $ticket->message);

        $otherMember = $this->member('other@example.com', '0242222222');
        $this->actingAs($otherMember, 'member')
            ->get(route('member.support.show', $ticket))
            ->assertNotFound();
    }

    public function test_staff_can_access_member_messages_and_members_can_read_staff_replies(): void
    {
        $member = $this->member('member@example.com', '0241111111');
        $ticket = SupportTicket::create([
            'member_id' => $member->id,
            'subject' => 'Profile question',
            'message' => 'I need help with my profile.',
            'last_reply_at' => now(),
        ]);
        $staff = $this->staff('staff@example.com', 'Staff');

        $this->actingAs($staff)
            ->get('/admin/support-tickets')
            ->assertOk()
            ->assertSee('Profile question');

        $this->actingAs($staff)
            ->get("/admin/support-tickets/{$ticket->id}/edit")
            ->assertOk();

        MemberFeedback::create([
            'member_id' => $member->id,
            'category' => 'app_review',
            'subject' => 'A helpful portal',
            'message' => 'The portal is easy to use.',
        ]);

        $this->actingAs($staff)
            ->get('/admin/member-feedback')
            ->assertOk()
            ->assertSee('A helpful portal');

        $ticket->replies()->create([
            'sender_type' => 'admin',
            'user_id' => $staff->id,
            'message' => 'We have received your request and will help shortly.',
        ]);
        $ticket->update(['status' => 'in_progress', 'last_reply_at' => now()]);

        $this->actingAs($member, 'member')
            ->get(route('member.support.show', $ticket))
            ->assertOk()
            ->assertSee('We have received your request and will help shortly.');

        $this->assertDatabaseHas('support_ticket_replies', [
            'support_ticket_id' => $ticket->id,
            'sender_type' => 'admin',
        ]);
    }

    public function test_an_admin_can_queue_an_announcement_sms_for_a_selected_audience(): void
    {
        Queue::fake();

        $admin = $this->staff('admin@example.com', 'Admin');
        $visitor = $this->member('visitor@example.com', '0241111111', 'visitor');
        $member = $this->member('full-member@example.com', '0242222222', 'member');
        $announcement = Announcement::create([
            'title' => 'Harvest meeting',
            'description' => 'Please attend the parish harvest meeting on Saturday.',
            'is_published' => true,
        ]);

        $broadcast = app(SmsAnnouncementService::class)->queue(
            $announcement,
            $admin,
            'Harvest meeting: Please attend on Saturday.',
            'membership_status',
            ['member'],
        );

        $this->assertSame(1, $broadcast->recipient_count);
        $this->assertDatabaseHas('sms_broadcast_recipients', [
            'sms_broadcast_id' => $broadcast->id,
            'member_id' => $member->id,
            'phone' => '+233242222222',
            'status' => 'queued',
        ]);
        $this->assertDatabaseMissing('sms_broadcast_recipients', [
            'sms_broadcast_id' => $broadcast->id,
            'member_id' => $visitor->id,
        ]);
        Queue::assertPushed(SendSmsBroadcastRecipient::class, 1);

        $this->actingAs($admin)
            ->get('/admin/sms-broadcasts')
            ->assertOk()
            ->assertSee('Harvest meeting');

        $this->assertSame('queued', SmsBroadcast::findOrFail($broadcast->id)->status);
    }

    public function test_an_admin_can_queue_sms_for_societies_ministries_committees_and_individuals(): void
    {
        Queue::fake();

        $admin = $this->staff('admin@example.com', 'Admin');
        $societyMember = $this->member('society@example.com', '0241111111');
        $ministryMember = $this->member('ministry@example.com', '0242222222');
        $committeeMember = $this->member('committee@example.com', '0243333333');
        $individualMember = $this->member('individual@example.com', '0244444444');

        $society = Society::create(['name' => 'St. Vincent de Paul']);
        $ministry = Ministry::create(['name' => 'Youth Ministry']);
        $committee = Committee::create(['name' => 'Finance Committee']);
        $societyMember->societies()->attach($society->id, ['is_current' => true]);
        $ministryMember->ministries()->attach($ministry->id, ['is_current' => true]);
        $committeeMember->committees()->attach($committee->id, ['is_current' => true]);

        $announcement = Announcement::create([
            'title' => 'Important meeting',
            'description' => 'Please attend.',
            'is_published' => true,
        ]);
        $service = app(SmsAnnouncementService::class);

        $societyBroadcast = $service->queue($announcement, $admin, 'Society meeting.', 'society', [$society->id]);
        $ministryBroadcast = $service->queue($announcement, $admin, 'Ministry meeting.', 'ministry', [$ministry->id]);
        $committeeBroadcast = $service->queue($announcement, $admin, 'Committee meeting.', 'committee', [$committee->id]);
        $individualBroadcast = $service->queue($announcement, $admin, 'A personal reminder.', 'individual', [$individualMember->id]);

        $this->assertSame(1, $societyBroadcast->recipient_count);
        $this->assertSame(1, $ministryBroadcast->recipient_count);
        $this->assertSame(1, $committeeBroadcast->recipient_count);
        $this->assertSame(1, $individualBroadcast->recipient_count);
        $this->assertSame('Societies: St. Vincent de Paul', $societyBroadcast->audience_label);
        $this->assertSame('Ministries: Youth Ministry', $ministryBroadcast->audience_label);
        $this->assertSame('Committees: Finance Committee', $committeeBroadcast->audience_label);
        $this->assertStringContainsString($individualMember->parish_id, $individualBroadcast->audience_label);
        $this->assertDatabaseHas('sms_broadcast_recipients', [
            'sms_broadcast_id' => $societyBroadcast->id,
            'member_id' => $societyMember->id,
        ]);
        $this->assertDatabaseHas('sms_broadcast_recipients', [
            'sms_broadcast_id' => $ministryBroadcast->id,
            'member_id' => $ministryMember->id,
        ]);
        $this->assertDatabaseHas('sms_broadcast_recipients', [
            'sms_broadcast_id' => $committeeBroadcast->id,
            'member_id' => $committeeMember->id,
        ]);
        $this->assertDatabaseHas('sms_broadcast_recipients', [
            'sms_broadcast_id' => $individualBroadcast->id,
            'member_id' => $individualMember->id,
        ]);
        Queue::assertPushed(SendSmsBroadcastRecipient::class, 4);
    }

    public function test_a_queued_sms_broadcast_records_a_successful_provider_submission(): void
    {
        config(['services.arkesel.api_key' => 'test-key']);
        Http::fake([
            'https://sms.arkesel.com/sms/api*' => Http::response('accepted', 200),
        ]);
        Queue::fake();

        $admin = $this->staff('admin@example.com', 'Admin');
        $member = $this->member('member@example.com', '0241111111');
        $announcement = Announcement::create([
            'title' => 'Parish meeting',
            'description' => 'Meeting after Mass.',
            'is_published' => true,
        ]);

        $broadcast = app(SmsAnnouncementService::class)->queue(
            $announcement,
            $admin,
            'Parish meeting after Mass.',
        );
        $recipientId = $broadcast->recipients()->value('id');

        (new SendSmsBroadcastRecipient($recipientId))->handle();

        $this->assertDatabaseHas('sms_broadcast_recipients', [
            'id' => $recipientId,
            'member_id' => $member->id,
            'status' => 'sent',
        ]);
        $this->assertDatabaseHas('sms_broadcasts', [
            'id' => $broadcast->id,
            'status' => 'completed',
            'sent_count' => 1,
            'failed_count' => 0,
        ]);
        Http::assertSentCount(1);
    }

    private function member(string $email, string $phone, string $status = 'member'): Member
    {
        return Member::create([
            'first_name' => 'Portal',
            'surname' => 'Member',
            'email' => $email,
            'phone' => $phone,
            'password' => 'member-password',
            'membership_status' => $status,
        ]);
    }

    private function staff(string $email, string $role): User
    {
        $user = User::create([
            'name' => "{$role} User",
            'email' => $email,
            'password' => 'staff-password',
        ]);
        $user->assignRole(Role::findOrCreate($role, 'web'));

        return $user;
    }
}
