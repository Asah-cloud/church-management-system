<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('members', function (Blueprint $table) {
            // Rename last_name -> surname to match the new bio spec
            $table->renameColumn('last_name', 'surname');
        });

        Schema::table('members', function (Blueprint $table) {
            // Unique parish ID, auto-generated on creation (e.g. PAR-2026-0001)
            $table->string('parish_id')->unique()->nullable()->after('id');

            // New personal info fields
            $table->string('other_name')->nullable()->after('first_name');
            $table->string('nationality')->nullable()->after('marital_status');
            $table->string('occupation')->nullable()->after('nationality');
            $table->string('profession')->nullable()->after('occupation');
            $table->string('education_level')->nullable()->after('profession');
            $table->string('alternative_phone')->nullable()->after('phone');
            $table->string('gps_address')->nullable()->after('address');
        });
    }

    public function down(): void
    {
        Schema::table('members', function (Blueprint $table) {
            $table->dropColumn([
                'parish_id',
                'other_name',
                'nationality',
                'occupation',
                'profession',
                'education_level',
                'alternative_phone',
                'gps_address',
            ]);
        });

        Schema::table('members', function (Blueprint $table) {
            $table->renameColumn('surname', 'last_name');
        });
    }
};