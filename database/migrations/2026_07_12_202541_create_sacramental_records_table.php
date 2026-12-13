<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sacramental_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('member_id')->constrained()->cascadeOnDelete();
            $table->enum('sacrament', ['baptism', 'confirmation', 'holy_communion', 'marriage', 'ordination']);
            $table->date('date')->nullable();
            $table->string('parish')->nullable();
            $table->string('priest')->nullable();
            $table->string('certificate_number')->nullable();
            $table->string('certificate_path')->nullable(); // uploaded scan/photo of the certificate
            $table->timestamps();

            // A member can only have one record per sacrament type
            // (e.g. only one Baptism entry) — prevents duplicates
            $table->unique(['member_id', 'sacrament']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sacramental_records');
    }
};