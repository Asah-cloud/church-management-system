<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sms_broadcasts', function (Blueprint $table) {
            $table->string('audience_type')->default('all');
            $table->json('audience_ids')->nullable();
            $table->text('audience_label')->nullable();
        });

        // Preserve the meaning of broadcasts that were created before the
        // expanded audience selector was introduced.
        DB::table('sms_broadcasts')
            ->whereNotNull('membership_statuses')
            ->update(['audience_type' => 'membership_status']);
    }

    public function down(): void
    {
        Schema::table('sms_broadcasts', function (Blueprint $table) {
            $table->dropColumn(['audience_type', 'audience_ids', 'audience_label']);
        });
    }
};
