<?php

namespace App\Support;

use InvalidArgumentException;

/**
 * Normalises member phone numbers to the internationally portable E.164 form.
 *
 * Ghanaian local numbers such as 024 123 4567 are stored as +233241234567.
 * Numbers from other countries must include their country code, for example
 * +447700900123 or 00447700900123.
 */
final class PhoneNumber
{
    public static function normalize(string $value): string
    {
        $value = trim($value);

        if ($value === '') {
            throw new InvalidArgumentException('A phone number is required.');
        }

        // Spaces, brackets, dots and hyphens are harmless formatting. Letters
        // and multiple/misplaced plus signs are not accepted silently.
        if (preg_match('/[a-z]/i', $value)) {
            throw new InvalidArgumentException('Enter a phone number using digits and an optional country code.');
        }

        $number = preg_replace('/[\s().-]/', '', $value);

        if ($number === null || $number === '') {
            throw new InvalidArgumentException('Enter a valid phone number.');
        }

        if (str_starts_with($number, '00')) {
            $number = '+' . substr($number, 2);
        }

        // Ghana local numbers have a leading zero and nine following digits.
        if (preg_match('/^0(\d{9})$/', $number, $matches)) {
            $number = '+233' . $matches[1];
        } elseif (preg_match('/^2330?(\d{9})$/', $number, $matches)) {
            // Accept 233241234567 and the commonly typed 2330241234567.
            $number = '+233' . $matches[1];
        } elseif (preg_match('/^\+2330(\d{9})$/', $number, $matches)) {
            // Accept +233 024 123 4567, while storing the valid E.164 form.
            $number = '+233' . $matches[1];
        }

        // E.164: a non-zero country-code digit followed by up to 14 digits.
        if (! preg_match('/^\+[1-9]\d{7,14}$/', $number)) {
            throw new InvalidArgumentException(
                'Use a Ghana number such as 024 123 4567, or an international number beginning with + or 00.'
            );
        }

        return $number;
    }
}
