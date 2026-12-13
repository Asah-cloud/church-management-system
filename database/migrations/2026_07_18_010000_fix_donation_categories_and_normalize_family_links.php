<?php

use App\Support\PhoneNumber;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // The form and report already include Youth Harvest. Rebuild the
        // database enum/check constraint so the selected value can be saved.
        Schema::table('donations', function (Blueprint $table) {
            $table->enum('category', [
                'harvest',
                'youth_harvest',
                'building_fund',
                'thanksgiving',
                'welfare',
                'donation',
            ])->change();
        });

        // Older family invitations may have used a Ghana local format while
        // member records are stored as E.164. Make existing records matchable
        // without discarding an invalid legacy number.
        foreach (DB::table('family_links')->select('id', 'invited_phone')->orderBy('id')->cursor() as $link) {
            try {
                $phone = PhoneNumber::normalize($link->invited_phone);
            } catch (InvalidArgumentException) {
                continue;
            }

            DB::table('family_links')->where('id', $link->id)->update([
                'invited_phone' => $phone,
            ]);
        }

        foreach (DB::table('family_links')->whereNull('related_member_id')->orderBy('id')->cursor() as $link) {
            $memberId = DB::table('members')
                ->where('phone_normalized', $link->invited_phone)
                ->where('id', '!=', $link->head_member_id)
                ->value('id');

            if ($memberId) {
                DB::table('family_links')->where('id', $link->id)->update([
                    'related_member_id' => $memberId,
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            $table->enum('category', [
                'harvest',
                'building_fund',
                'thanksgiving',
                'welfare',
                'donation',
            ])->change();
        });
    }
};
