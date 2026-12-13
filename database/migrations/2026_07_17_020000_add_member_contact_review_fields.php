<?php

use App\Support\PhoneNumber;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('members', function (Blueprint $table) {
            $table->string('phone_normalized', 16)->nullable()->index()->after('phone');
            $table->string('alternative_phone_normalized', 16)->nullable()->index()->after('alternative_phone');
            $table->boolean('needs_review')->default(false)->index()->after('membership_status');
            $table->text('review_notes')->nullable()->after('needs_review');
            $table->timestamp('profile_reviewed_at')->nullable()->after('review_notes');
            $table->foreignId('profile_reviewed_by')->nullable()->after('profile_reviewed_at')
                ->constrained('users')->nullOnDelete();
        });

        // Bring historical phone data into the same comparable form. Invalid
        // legacy entries are preserved but left without a normalized value for
        // staff to correct; this migration never deletes member information.
        foreach (DB::table('members')->select('id', 'phone', 'alternative_phone')->orderBy('id')->cursor() as $member) {
            $updates = [];

            foreach (['phone', 'alternative_phone'] as $column) {
                if (blank($member->{$column})) {
                    continue;
                }

                try {
                    $normalized = PhoneNumber::normalize($member->{$column});
                    $updates[$column] = $normalized;
                    $updates["{$column}_normalized"] = $normalized;
                } catch (\InvalidArgumentException) {
                    // Keep the legacy value intact until staff can correct it.
                }
            }

            if ($updates !== []) {
                DB::table('members')->where('id', $member->id)->update($updates);
            }
        }
    }

    public function down(): void
    {
        Schema::table('members', function (Blueprint $table) {
            $table->dropForeign(['profile_reviewed_by']);
            $table->dropIndex(['phone_normalized']);
            $table->dropIndex(['alternative_phone_normalized']);
            $table->dropIndex(['needs_review']);
            $table->dropColumn([
                'phone_normalized',
                'alternative_phone_normalized',
                'needs_review',
                'review_notes',
                'profile_reviewed_at',
                'profile_reviewed_by',
            ]);
        });
    }
};
