<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('donations', function (Blueprint $table) {
            $table->id();

            // Nullable — supports walk-in/anonymous givers who aren't registered members
            $table->foreignId('member_id')->nullable()->constrained()->nullOnDelete();
            // Used when there's no member_id (walk-in donor's name, or "Anonymous")
            $table->string('donor_name')->nullable();

            $table->enum('category', ['harvest', 'building_fund', 'thanksgiving', 'welfare', 'donation']);
            $table->decimal('amount', 10, 2);
            $table->enum('payment_method', ['cash', 'mobile_money', 'bank_transfer', 'cheque']);
            $table->date('date');
            $table->string('receipt_number')->unique();
            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donations');
    }
};