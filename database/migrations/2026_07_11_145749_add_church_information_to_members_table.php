<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('members', function (Blueprint $table) {
            // join_date already exists — reused as "Date Joined Parish"
            $table->string('scc')->nullable()->comment('Small Christian Community')->after('join_date');
            $table->string('mass_centre')->nullable()->after('scc');
            $table->string('home_station')->nullable()->after('mass_centre');

            $table->boolean('is_baptized')->default(false)->after('home_station');
            $table->boolean('is_confirmed')->default(false)->after('is_baptized');
            $table->boolean('first_holy_communion')->default(false)->after('is_confirmed');

            // Marriage status specifically within the church (distinct from civil marital_status)
            $table->string('church_marriage_status')->nullable()->after('first_holy_communion');
            $table->date('date_of_marriage')->nullable()->after('church_marriage_status');
        });
    }

    public function down(): void
    {
        Schema::table('members', function (Blueprint $table) {
            $table->dropColumn([
                'scc',
                'mass_centre',
                'home_station',
                'is_baptized',
                'is_confirmed',
                'first_holy_communion',
                'church_marriage_status',
                'date_of_marriage',
            ]);
        });
    }
};