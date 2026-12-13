<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('member_society', function (Blueprint $table) {
            $table->string('membership_number')->nullable()->after('society_id');
            $table->string('position_held')->nullable()->after('membership_number');
        });
    }

    public function down(): void
    {
        Schema::table('member_society', function (Blueprint $table) {
            $table->dropColumn(['membership_number', 'position_held']);
        });
    }
};