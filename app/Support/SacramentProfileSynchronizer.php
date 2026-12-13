<?php

namespace App\Support;

use App\Models\Member;

final class SacramentProfileSynchronizer
{
    /**
     * Keep the relevant profile indicators aligned when a sacramental record
     * is created, changed, or removed. Only sacraments involved in the change
     * are touched, so legacy values entered directly on a profile are kept.
     *
     * @param  array<int, string|null>  $sacraments
     */
    public static function synchronize(Member $member, array $sacraments): void
    {
        $profileFields = [
            'baptism' => 'is_baptized',
            'confirmation' => 'is_confirmed',
            'holy_communion' => 'first_holy_communion',
        ];

        $attributes = [];

        foreach (array_unique($sacraments) as $sacrament) {
            if (! isset($profileFields[$sacrament])) {
                continue;
            }

            $attributes[$profileFields[$sacrament]] = $member->sacramentalRecords()
                ->where('sacrament', $sacrament)
                ->exists();
        }

        if ($attributes !== []) {
            $member->forceFill($attributes)->saveQuietly();
        }
    }
}
