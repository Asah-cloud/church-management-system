<?php

namespace App\Support;

use App\Models\Member;
use Illuminate\Validation\ValidationException;

final class MemberPhoneGuard
{
    /**
     * Prevents a number from being used as either a primary or alternative
     * contact number for more than one member.
     *
     * @param  array<string, string|null>  $phones
     */
    public static function ensureAvailable(array $phones, ?Member $except = null): void
    {
        $phones = array_filter($phones, fn (?string $phone): bool => filled($phone));
        $errors = [];

        if (count($phones) !== count(array_unique($phones))) {
            foreach (array_keys($phones) as $field) {
                $errors[$field] = 'Use a different number for the primary and alternative phone fields.';
            }
        }

        foreach ($phones as $field => $phone) {
            $member = Member::query()
                ->when($except, fn ($query) => $query->whereKeyNot($except->getKey()))
                ->where(function ($query) use ($phone): void {
                    $query->where('phone_normalized', $phone)
                        ->orWhere('alternative_phone_normalized', $phone);
                })
                ->first();

            if ($member) {
                $errors[$field] = "This phone number is already registered to {$member->full_name} ({$member->parish_id}).";
            }
        }

        if ($errors !== []) {
            throw ValidationException::withMessages($errors);
        }
    }
}
