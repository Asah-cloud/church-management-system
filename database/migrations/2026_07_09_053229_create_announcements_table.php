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
    Schema::create('announcements', function (Blueprint $table) {
        $table->id();
        $table->string('title');
        $table->text('description');
        // Optional file attachment (PDF, image, doc) members can download
        $table->string('attachment_path')->nullable();
        // Optional image shown in the dashboard slideshow
        $table->string('image_path')->nullable();
        // Controls whether it's currently shown on the dashboard
        $table->boolean('is_published')->default(true);
        // Lets us schedule announcements to stop showing after a certain date (optional use)
        $table->timestamp('expires_at')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('announcements');
    }
};
