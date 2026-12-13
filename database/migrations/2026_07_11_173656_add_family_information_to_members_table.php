<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('members', function (Blueprint $table) {
            $table->string('father_name')->nullable()->after('date_of_marriage');
            $table->string('mother_name')->nullable()->after('father_name');
            $table->string('spouse_name')->nullable()->after('mother_name');
            $table->unsignedInteger('number_of_children')->nullable()->after('spouse_name');
            // Stored as free text — one name per line, or comma-separated, admin/member's choice
            $table->text('children_names')->nullable()->after('number_of_children');

            $table->string('emergency_contact_name')->nullable()->after('children_names');
            $table->string('emergency_contact_relationship')->nullable()->after('emergency_contact_name');
            $table->string('emergency_contact_phone')->nullable()->after('emergency_contact_relationship');
        });
    }

    public function down(): void
    {
        Schema::table('members', function (Blueprint $table) {
            $table->dropColumn([
                'father_name',
                'mother_name',
                'spouse_name',
                'number_of_children',
                'children_names',
                'emergency_contact_name',
                'emergency_contact_relationship',
                'emergency_contact_phone',
            ]);
        });
    }
};