<?php

namespace App\Console\Commands;

use App\Models\BirthdayWish;
use App\Models\Member;
use App\Notifications\BirthdayWishNotification;
use Carbon\CarbonImmutable;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

/**
 * Sends birthday SMS messages for one calendar day in the Accra timezone.
 *
 * The BirthdayWish table acts as a per-member/per-year delivery ledger. This
 * makes it safe to schedule the command twice daily and safe to run it again
 * manually for testing with the optional --date argument.
 */
class SendBirthdayWishes extends Command
{
    protected $signature = 'members:send-birthday-wishes {--date= : Send wishes for a specific date (YYYY-MM-DD)}';

    protected $description = 'Send SMS birthday wishes to members celebrating today';

    public function handle(): int
    {
        $date = $this->birthdayDate();

        if (! $date) {
            return self::FAILURE;
        }

        if (! config('services.arkesel.api_key')) {
            $this->error('Arkesel is not configured. No birthday wishes were sent.');

            return self::FAILURE;
        }

        $sent = 0;
        $skipped = 0;

        Member::query()
            ->whereNotNull('date_of_birth')
            ->whereNotNull('phone')
            ->whereMonth('date_of_birth', $date->month)
            ->whereDay('date_of_birth', $date->day)
            ->orderBy('id')
            ->eachById(function (Member $member) use ($date, &$sent, &$skipped): void {
                // Reserve the year's birthday message before contacting the
                // provider. On failure we remove it so a later run can retry.
                $birthdayWish = BirthdayWish::firstOrCreate(
                    [
                        'member_id' => $member->id,
                        'year' => $date->year,
                    ],
                    [
                        'sent_at' => now('Africa/Accra'),
                    ],
                );

                if (! $birthdayWish->wasRecentlyCreated) {
                    $skipped++;

                    return;
                }

                try {
                    $member->notify(new BirthdayWishNotification());
                    $sent++;
                } catch (\Throwable $exception) {
                    $birthdayWish->delete();

                    Log::error('Birthday SMS notification failed.', [
                        'member_id' => $member->id,
                        'error' => $exception->getMessage(),
                    ]);

                    $this->error("Could not send a birthday wish to member #{$member->id}.");
                }
            });

        $this->info("Birthday wishes sent: {$sent}. Already sent this year: {$skipped}.");

        return self::SUCCESS;
    }

    private function birthdayDate(): ?CarbonImmutable
    {
        $value = $this->option('date');

        if (! $value) {
            return now('Africa/Accra')->toImmutable();
        }

        try {
            return CarbonImmutable::createFromFormat('Y-m-d', $value, 'Africa/Accra')->startOfDay();
        } catch (\Throwable) {
            $this->error('The --date option must use the YYYY-MM-DD format.');

            return null;
        }
    }
}
