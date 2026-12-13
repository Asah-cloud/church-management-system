<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('family_links', function (Blueprint $table) {
            $table->id();

            // The member who added this family relationship
            $table->foreignId('head_member_id')->constrained('members')->cascadeOnDelete();

            // Filled in once a matching phone number registers/is found — null until then
            $table->foreignId('related_member_id')->nullable()->constrained('members')->nullOnDelete();

            // What the Head typed before the actual member existed/was matched
            $table->string('invited_name');
            $table->string('invited_phone');

            $table->enum('relationship', ['spouse', 'child', 'parent', 'sibling', 'guardian', 'other']);

            // The Head's act of creating this link counts as their confirmation
            $table->boolean('confirmed_by_head')->default(true);
            // The invitee must separately confirm they are who the Head says they are
            $table->boolean('confirmed_by_invitee')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('family_links');
    }
};