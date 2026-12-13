<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('member_educations', function (Blueprint $table) {
            $table->string('professional_certifications')->nullable()->after('qualification_obtained');
        });
    }

    public function down(): void
    {
        Schema::table('member_educations', function (Blueprint $table) {
            $table->dropColumn('professional_certifications');
        });
    }
};