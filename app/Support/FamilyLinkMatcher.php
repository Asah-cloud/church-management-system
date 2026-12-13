<?php

namespace App\Support;

use App\Models\FamilyLink;
use App\Models\Member;

final class FamilyLinkMatcher
{
    /**
     * Attach every pending family invitation that was sent to this member's
     * phone number. An invitation still requires the member's confirmation.
     */
    public static function matchPendingInvitations(Member $member): int
    {
        $phone = $member->phone_normalized ?: $member->phone;

        if (blank($phone)) {
            return 0;
        }

        return FamilyLink::query()
            ->whereNull('related_member_id')
            ->where('invited_phone', $phone)
            ->where('head_member_id', '!=', $member->id)
            ->update(['related_member_id' => $member->id]);
    }
}
