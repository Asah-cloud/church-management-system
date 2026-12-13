<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('family_links', function (Blueprint $table) {
            $table->enum('relationship', [
                'spouse',
                'child',
                'parent',
                'father',
                'mother',
                'sibling',
                'guardian',
                'other',
            ])->change();
        });
    }

    public function down(): void
    {
        Schema::table('family_links', function (Blueprint $table) {
            $table->enum('relationship', [
                'spouse',
                'child',
                'parent',
                'sibling',
                'guardian',
                'other',
            ])->change();
        });
    }
};
