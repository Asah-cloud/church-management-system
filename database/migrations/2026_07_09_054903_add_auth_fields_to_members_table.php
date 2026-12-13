<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('members', function (Blueprint $table) {
            // Password for logging into the self-service portal
            $table->string('password')->nullable()->after('email');

            // Marks whether they still need to change their auto-generated password
            // (used for the "change password on first login" flow from the SMS welcome message)
            $table->boolean('must_change_password')->default(false)->after('password');

            $table->timestamp('email_verified_at')->nullable()->after('must_change_password');

            // Required for Laravel's "remember me" login feature
            $table->rememberToken()->after('email_verified_at');
        });
    }

    public function down(): void
    {
        Schema::table('members', function (Blueprint $table) {
            $table->dropColumn(['password', 'must_change_password', 'email_verified_at', 'remember_token']);
        });
    }
};