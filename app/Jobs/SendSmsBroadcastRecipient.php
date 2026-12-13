<?php

namespace App\Jobs;

use App\Models\SmsBroadcast;
use App\Models\SmsBroadcastRecipient;
use App\Notifications\SmsAnnouncementNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

/**
 * Sends exactly one recipient of a parish SMS broadcast and records its result.
 * One job per recipient makes a large announcement observable and recoverable:
 * a single failed number does not stop the rest of the audience.
 */
class SendSmsBroadcastRecipient implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 1;

    public function __construct(public readonly int $recipientId) {}

    public function handle(): void
    {
        $recipient = SmsBroadcastRecipient::query()
            ->with(['broadcast', 'member'])
            ->find($this->recipientId);

        if (! $recipient || $recipient->status !== 'queued' || ! $recipient->broadcast) {
            return;
        }

        // Claim the recipient before calling the provider, so two workers do
        // not submit the same message at the same time.
        $claimed = SmsBroadcastRecipient::query()
            ->whereKey($recipient->id)
            ->where('status', 'queued')
            ->update(['status' => 'sending']);

        if ($claimed === 0) {
            return;
        }

        $broadcast = $recipient->broadcast;

        if ($broadcast->status === 'queued') {
            $broadcast->update(['status' => 'sending']);
        }

        try {
            if (! $recipient->member) {
                throw new \RuntimeException('The linked member no longer exists.');
            }

            $recipient->member->notify(new SmsAnnouncementNotification($broadcast->message));

            $recipient->update([
                'status' => 'sent',
                'sent_at' => now(),
                'error_message' => null,
            ]);
            $broadcast->increment('sent_count');
        } catch (\Throwable $exception) {
            $recipient->update([
                'status' => 'failed',
                'error_message' => str($exception->getMessage())->limit(1000, '')->toString(),
            ]);
            $broadcast->increment('failed_count');

            Log::error('SMS announcement recipient failed.', [
                'sms_broadcast_id' => $broadcast->id,
                'recipient_id' => $recipient->id,
                'member_id' => $recipient->member_id,
                'error' => $exception->getMessage(),
            ]);
        }

        $this->finishBroadcastIfComplete($broadcast->fresh());
    }

    /**
     * Mark the parent broadcast complete only after no recipient remains in a
     * queued/sending state. This gives staff an accurate final status.
     */
    private function finishBroadcastIfComplete(SmsBroadcast $broadcast): void
    {
        if ($broadcast->recipients()->whereIn('status', ['queued', 'sending'])->exists()) {
            return;
        }

        $broadcast->update([
            'status' => $broadcast->failed_count > 0 ? 'completed_with_errors' : 'completed',
            'sent_at' => now(),
        ]);
    }
}
