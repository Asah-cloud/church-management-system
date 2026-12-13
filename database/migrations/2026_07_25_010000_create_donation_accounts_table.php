<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('donation_accounts', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('subtitle')->nullable();
            $table->json('payment_details');
            $table->text('instructions')->nullable();
            $table->string('theme')->default('navy');
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        $now = now();

        DB::table('donation_accounts')->insert([
            [
                'title' => 'Queen of Peace Catholic Church Madina',
                'subtitle' => 'Parish mobile money account details',
                'payment_details' => json_encode([
                    'MTN MoMo' => '059 582 0302',
                    'Telecel Cash' => '020 321 4735',
                ]),
                'instructions' => 'Use the payment reference from your mobile money transaction when submitting your donation request.',
                'theme' => 'parish',
                'is_active' => true,
                'sort_order' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Queen of Peace Parish Youth',
                'subtitle' => 'Youth mobile money account details',
                'payment_details' => json_encode([
                    'MoMo Number' => '053 882 9187',
                    'MoMo Name' => 'Sarah Obeng / Queen of Peace Parish Youth',
                ]),
                'instructions' => 'Please include your payment reference when submitting your donation request for verification.',
                'theme' => 'youth',
                'is_active' => true,
                'sort_order' => 2,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('donation_accounts');
    }
};
