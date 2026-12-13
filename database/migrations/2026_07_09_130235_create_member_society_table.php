<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('member_society', function (Blueprint $table) {
        $table->id();
        $table->foreignId('member_id')->constrained()->cascadeOnDelete();
        $table->foreignId('society_id')->constrained()->cascadeOnDelete();
        $table->date('date_started')->nullable();
        $table->date('date_ended')->nullable();
        // true = still active in this society (the "currently in" option),
        // regardless of whether date_ended is set
        $table->boolean('is_current')->default(true);
        $table->timestamps();

        // Prevents a member being added to the same society twice
        $table->unique(['member_id', 'society_id']);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('member_society');
    }
};
