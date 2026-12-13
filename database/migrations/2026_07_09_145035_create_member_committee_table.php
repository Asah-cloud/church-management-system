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
    Schema::create('member_committee', function (Blueprint $table) {
        $table->id();
        $table->foreignId('member_id')->constrained()->cascadeOnDelete();
        $table->foreignId('committee_id')->constrained()->cascadeOnDelete();
        $table->date('date_started')->nullable();
        $table->date('date_ended')->nullable();
        $table->boolean('is_current')->default(true);
        $table->timestamps();
        $table->unique(['member_id', 'committee_id']);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('member_committee');
    }
};
