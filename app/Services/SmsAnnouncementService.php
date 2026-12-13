<?php

namespace App\Services;

use App\Jobs\SendSmsBroadcastRecipient;
use App\Models\Announcement;
use App\Models\Committee;
use App\Models\Member;
use App\Models\Ministry;
use App\Models\SmsBroadcast;
use App\Models\Society;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

/**
 * Builds and queues targeted parish SMS broadcasts.
 *
 * It records an immutable broadcast and one recipient row per member before
 * the external SMS provider is called. This gives staff a delivery audit trail
 * and keeps the Filament page responsive, even for a large audience.
 */
class SmsAnnouncementService
{
    /**
     * Queue one personalised recipient record per member. The actual provider
     * call happens in a queue worker so the staff page remains responsive.
     *
     * @param  array<int, int|string>|null  $audienceIds
     */
    public function queue(
        Announcement $announcement,
        User $sentBy,
        string $message,
        string $audienceType = 'all',
        ?array $audienceIds = null,
    ): SmsBroadcast {
        $audienceType = trim($audienceType);
        $audienceIds = array_values(array_unique(array_filter($audienceIds ?? [], fn ($id) => filled($id))));

        $this->ensureValidAudience($audienceType, $audienceIds);

        return DB::transaction(function () use ($announcement, $sentBy, $message, $audienceType, $audienceIds): SmsBroadcast {
            $broadcast = SmsBroadcast::create([
                'announcement_id' => $announcement->id,
                'sent_by' => $sentBy->id,
                'title' => $announcement->title,
                'message' => trim($message),
                // Kept for compatibility with earlier reports and broadcasts.
                'membership_statuses' => $audienceType === 'membership_status' ? $audienceIds : null,
                'audience_type' => $audienceType,
                'audience_ids' => $audienceIds ?: null,
                'audience_label' => $this->audienceLabel($audienceType, $audienceIds),
                'status' => 'queued',
            ]);

            // Start with members who have a usable phone number, then apply
            // exactly one requested audience filter below.
            $members = Member::query()
                ->whereNotNull('phone')
                ->where('phone', '!=', '');

            $this->applyAudience($members, $audienceType, $audienceIds);

            $recipients = [];

            $members->orderBy('id')->eachById(function (Member $member) use (&$recipients, $broadcast): void {
                $recipient = $broadcast->recipients()->create([
                    'member_id' => $member->id,
                    'phone' => $member->phone,
                ]);

                $recipients[] = $recipient->id;
            });

            $broadcast->update([
                'recipient_count' => count($recipients),
                'status' => $recipients === [] ? 'completed' : 'queued',
                'sent_at' => $recipients === [] ? now() : null,
            ]);

            // Jobs are dispatched after commit so no worker can try to send a
            // recipient record that has not been saved yet.
            foreach ($recipients as $recipientId) {
                SendSmsBroadcastRecipient::dispatch($recipientId)->afterCommit();
            }

            return $broadcast->fresh();
        });
    }

    /**
     * @param  array<int, int|string>  $audienceIds
     */
    private function ensureValidAudience(string $audienceType, array $audienceIds): void
    {
        $validTypes = ['all', 'membership_status', 'society', 'ministry', 'committee', 'individual'];

        if (! in_array($audienceType, $validTypes, true)) {
            throw new \InvalidArgumentException('Choose a valid SMS audience.');
        }

        if ($audienceType !== 'all' && $audienceIds === []) {
            throw new \InvalidArgumentException('Choose at least one recipient group or individual.');
        }
    }

    /**
     * @param  Builder<Member>  $members
     * @param  array<int, int|string>  $audienceIds
     */
    /**
     * Apply the selected audience without duplicating members. Relationship
     * filters also require active membership in the chosen group.
     */
    private function applyAudience(Builder $members, string $audienceType, array $audienceIds): void
    {
        match ($audienceType) {
            'membership_status' => $members->whereIn('membership_status', $audienceIds),
            'society' => $members->whereHas('societies', fn (Builder $query) => $query
                ->whereIn('societies.id', $audienceIds)
                ->where('member_society.is_current', true)),
            'ministry' => $members->whereHas('ministries', fn (Builder $query) => $query
                ->whereIn('ministries.id', $audienceIds)
                ->where('member_ministry.is_current', true)),
            'committee' => $members->whereHas('committees', fn (Builder $query) => $query
                ->whereIn('committees.id', $audienceIds)
                ->where('member_committee.is_current', true)),
            'individual' => $members->whereIn('id', $audienceIds),
            default => null,
        };
    }

    /**
     * @param  array<int, int|string>  $audienceIds
     */
    private function audienceLabel(string $audienceType, array $audienceIds): string
    {
        return match ($audienceType) {
            'all' => 'All members',
            'membership_status' => 'Membership status: '.collect($audienceIds)
                ->map(fn (string $status) => str($status)->replace('_', ' ')->title())
                ->implode(', '),
            'society' => 'Societies: '.$this->labelsFor(Society::class, $audienceIds),
            'ministry' => 'Ministries: '.$this->labelsFor(Ministry::class, $audienceIds),
            'committee' => 'Committees: '.$this->labelsFor(Committee::class, $audienceIds),
            'individual' => 'Individuals: '.Member::query()
                ->whereIn('id', $audienceIds)
                ->orderBy('surname')
                ->orderBy('first_name')
                ->get()
                ->map(fn (Member $member) => "{$member->parish_id} — {$member->full_name}")
                ->implode(', '),
        };
    }

    /**
     * @param  class-string<Society|Ministry|Committee>  $model
     * @param  array<int, int|string>  $ids
     */
    private function labelsFor(string $model, array $ids): string
    {
        return $model::query()
            ->whereIn('id', $ids)
            ->orderBy('name')
            ->pluck('name')
            ->implode(', ');
    }
}
