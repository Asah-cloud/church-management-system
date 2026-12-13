<?php

namespace App\Support;

use App\Models\Member;

final class MemberProfileLoader
{
    /**
     * Loads every relation shown on the member profile summary in one place,
     * ensuring members and staff see the same up-to-date record.
     */
    public static function load(Member $member): Member
    {
        return $member->load([
            'educations' => fn ($query) => $query->orderByDesc('end_year'),
            'societies',
            'societyServiceNotes.society',
            'ministries',
            'committees',
            'sacramentalRecords' => fn ($query) => $query->orderByDesc('date'),
            'donations' => fn ($query) => $query->orderByDesc('date'),
            'familyLinksAsHead.relatedMember',
            'familyLinksAsRelated.head',
            'familyDependents' => fn ($query) => $query->orderByDesc('date_of_birth'),
            'reviewedBy',
        ]);
    }
}
