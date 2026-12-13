<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('members', function (Blueprint $table) {
            $table->string('global_member_id')->nullable()->unique()->after('parish_id');
        });

        // Existing members retain their current Parish ID because their SCC
        // cannot be safely guessed. They receive a system-wide ID immediately.
        $sequence = 1;
        $year = now()->year;

        foreach (DB::table('members')->whereNull('global_member_id')->orderBy('id')->get(['id']) as $member) {
            DB::table('members')
                ->where('id', $member->id)
                ->update([
                    'global_member_id' => sprintf('MEM-%d-%06d', $year, $sequence++),
                ]);
        }
    }

    public function down(): void
    {
        Schema::table('members', function (Blueprint $table) {
            $table->dropUnique(['global_member_id']);
            $table->dropColumn('global_member_id');
        });
    }
};
