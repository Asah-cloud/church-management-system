<?php

namespace App\Support;

use App\Models\Member;
use Illuminate\Support\Str;

final class FamilyProfileSynchronizer
{
    /**
     * Keep the legacy profile child fields aligned with the Family records.
     * A child can be a linked member, an invitation awaiting registration, or
     * a manually added child without a portal account.
     */
    public static function synchronize(Member $member): void
    {
        $outgoingChildren = $member->familyLinksAsHead()
            ->where('relationship', 'child')
            ->with('relatedMember')
            ->get()
            ->map(fn ($link): string => $link->relatedMember?->full_name ?? $link->invited_name);

        $incomingChildren = $member->familyLinksAsRelated()
            ->where('relationship', 'parent')
            ->where('confirmed_by_invitee', true)
            ->with('head')
            ->get()
            ->map(fn ($link): ?string => $link->head?->full_name);

        $manualChildren = $member->familyDependents()
            ->where('relationship', 'child')
            ->get()
            ->map(fn ($dependent): string => $dependent->full_name);

        $father = $member->familyLinksAsHead()
            ->where('relationship', 'father')
            ->with('relatedMember')
            ->latest()
            ->first();

        $mother = $member->familyLinksAsHead()
            ->where('relationship', 'mother')
            ->with('relatedMember')
            ->latest()
            ->first();

        $children = collect()
            ->concat($outgoingChildren)
            ->concat($incomingChildren)
            ->concat($manualChildren)
            ->map(fn (?string $name): string => trim((string) $name))
            ->filter()
            ->unique(fn (string $name): string => Str::lower($name))
            ->values();

        $attributes = [
            'number_of_children' => $children->count(),
            'children_names' => $children->implode(', '),
        ];

        // Do not erase values entered directly on the profile. A family link
        // only takes over the matching field when one has actually been added.
        if ($father) {
            $attributes['father_name'] = $father->relatedMember?->full_name ?? $father->invited_name;
        }

        if ($mother) {
            $attributes['mother_name'] = $mother->relatedMember?->full_name ?? $mother->invited_name;
        }

        $member->forceFill($attributes)->saveQuietly();
    }
}
