<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('donation_alert_settings', function (Blueprint $table) {
            $table->id();
            $table->string('donation_alert_phone')->nullable();
            $table->timestamps();
        });

        DB::table('donation_alert_settings')->insert([
            'id' => 1,
            'donation_alert_phone' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('donation_alert_settings');
    }
};
