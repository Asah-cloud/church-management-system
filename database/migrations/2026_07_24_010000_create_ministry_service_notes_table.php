<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ministry_service_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('member_id')->constrained()->cascadeOnDelete();
            $table->foreignId('ministry_id')->constrained()->cascadeOnDelete();
            $table->string('position_held');
            $table->date('date_started');
            $table->date('date_ended')->nullable();
            $table->text('achievements');
            $table->timestamps();

            $table->index(['member_id', 'date_started']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ministry_service_notes');
    }
};
