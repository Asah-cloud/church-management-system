<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('family_dependents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_member_id')->constrained('members')->cascadeOnDelete();
            $table->string('first_name');
            $table->string('other_name')->nullable();
            $table->string('surname');
            $table->enum('relationship', ['child', 'dependent'])->default('child');
            $table->date('date_of_birth');
            $table->enum('gender', ['male', 'female'])->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['parent_member_id', 'date_of_birth']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('family_dependents');
    }
};
