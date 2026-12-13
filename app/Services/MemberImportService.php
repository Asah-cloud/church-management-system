<?php

namespace App\Services;

use App\Models\Member;
use App\Notifications\ImportedMemberPasswordNotification;
use App\Support\PhoneNumber;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

/**
 * Imports a validated member spreadsheet as one all-or-nothing operation.
 *
 * The workflow first reads and validates every row. Only if the whole file is
 * clean does it create records, issue temporary passwords, and queue SMS
 * notifications. This avoids a partially imported parish register.
 */
class MemberImportService
{
    public const HEADERS = [
        'first_name', 'other_name', 'surname', 'email', 'phone', 'alternative_phone',
        'date_of_birth', 'gender', 'nationality', 'marital_status', 'occupation', 'profession',
        'address', 'gps_address', 'join_date', 'membership_status', 'scc', 'mass_centre',
        'home_station', 'is_baptized', 'is_confirmed', 'first_holy_communion',
        'church_marriage_status', 'date_of_marriage', 'father_name', 'mother_name',
        'spouse_name', 'number_of_children', 'children_names', 'emergency_contact_name',
        'emergency_contact_relationship', 'emergency_contact_phone', 'notes',
    ];

    /**
     * Validates the entire spreadsheet before creating any member. This means
     * a single bad row never produces a partially imported parish register.
     *
     * @return array{created: int, errors: array<int, string>, sms_queued: int}
     */
    public function import(string $path): array
    {
        [$records, $errors] = $this->prepare($path);

        if ($errors !== []) {
            return ['created' => 0, 'errors' => $errors, 'sms_queued' => 0];
        }

        // A transaction guarantees either every validated member is created or
        // none are. Notifications are sent only after this block succeeds.
        $importedMembers = DB::transaction(function () use ($records): array {
            $importedMembers = [];

            foreach ($records as $record) {
                $temporaryPassword = $this->temporaryPassword();

                $member = Member::create([
                    ...$record,
                    // This password is sent by encrypted queued SMS after
                    // the database transaction commits.
                    'password' => $temporaryPassword,
                    'must_change_password' => true,
                    'needs_review' => true,
                ]);

                $importedMembers[] = [$member, $temporaryPassword];
            }

            return $importedMembers;
        });

        // The notification is queued by Laravel, so a large import does not
        // make the administrator wait for every external SMS provider call.
        foreach ($importedMembers as [$member, $temporaryPassword]) {
            $member->notify(new ImportedMemberPasswordNotification($temporaryPassword));
        }

        return [
            'created' => count($records),
            'errors' => [],
            'sms_queued' => count($importedMembers),
        ];
    }

    /**
     * @return array{0: array<int, array<string, mixed>>, 1: array<int, string>}
     */
    /**
     * Read the spreadsheet and collect all validation failures before any
     * database write. The returned record list is safe to import atomically.
     */
    private function prepare(string $path): array
    {
        try {
            $spreadsheet = IOFactory::load($path);
            $rows = $spreadsheet->getActiveSheet()->toArray(null, false, false, false);
        } catch (\Throwable) {
            return [[], ['The file could not be read. Upload a valid .xlsx, .xls, or .csv file.']];
        }

        if (count($rows) < 2) {
            return [[], ['The file has no member rows. Download the template and add at least one member.']];
        }

        $headers = array_map(fn ($value): string => $this->normaliseHeader($value), array_shift($rows));
        $missing = array_diff(['first_name', 'surname', 'phone', 'scc'], $headers);

        if ($missing !== []) {
            return [[], ['Missing required column(s): '.implode(', ', $missing).'.']];
        }

        $records = [];
        $errors = [];
        $emails = [];
        $phones = [];

        foreach ($rows as $index => $row) {
            $rowNumber = $index + 2;
            $values = $this->rowValues($headers, $row);

            if ($this->isEmptyRow($values)) {
                continue;
            }

            [$record, $rowErrors] = $this->normaliseRecord($values, $rowNumber, $emails, $phones);

            if ($rowErrors !== []) {
                array_push($errors, ...$rowErrors);

                continue;
            }

            $records[] = $record;
        }

        if ($records === [] && $errors === []) {
            $errors[] = 'The file has no member rows.';
        }

        return [$records, $errors];
    }

    /**
     * @param  array<int, string>  $headers
     * @param  array<int, mixed>  $row
     * @return array<string, string|int|float|null>
     */
    private function rowValues(array $headers, array $row): array
    {
        $values = [];

        foreach ($headers as $column => $header) {
            if ($header === '') {
                continue;
            }

            $value = $row[$column] ?? null;
            $values[$header] = is_string($value) ? trim($value) : $value;
        }

        return $values;
    }

    /**
     * @param  array<string, string|int|float|null>  $values
     * @param  array<string, int>  $emails
     * @param  array<string, int>  $phones
     * @return array{0: array<string, mixed>, 1: array<int, string>}
     */
    /**
     * Convert one spreadsheet row to the exact Member attributes used by the
     * model. The passed-in trackers catch duplicates within the uploaded file,
     * while database queries catch records already in the parish register.
     */
    private function normaliseRecord(array $values, int $rowNumber, array &$emails, array &$phones): array
    {
        $errors = [];
        $firstName = $this->string($values['first_name'] ?? null);
        $surname = $this->string($values['surname'] ?? null);
        $email = $this->string($values['email'] ?? null);
        $phone = $this->string($values['phone'] ?? null);
        $alternativePhone = $this->string($values['alternative_phone'] ?? null);

        if (! $firstName) {
            $errors[] = "Row {$rowNumber}: first_name is required.";
        }

        if (! $surname) {
            $errors[] = "Row {$rowNumber}: surname is required.";
        }

        if ($email && ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Row {$rowNumber}: email is not valid.";
        }

        $email = $email ? mb_strtolower($email) : null;
        if ($email) {
            if (isset($emails[$email])) {
                $errors[] = "Row {$rowNumber}: email already appears on row {$emails[$email]}.";
            } elseif (Member::query()->whereRaw('LOWER(email) = ?', [$email])->exists()) {
                $errors[] = "Row {$rowNumber}: email is already registered.";
            } else {
                $emails[$email] = $rowNumber;
            }
        }

        $normalisedPhone = $this->normalisePhone($phone, 'phone', $rowNumber, $errors);
        $normalisedAlternativePhone = $alternativePhone
            ? $this->normalisePhone($alternativePhone, 'alternative_phone', $rowNumber, $errors)
            : null;

        if ($normalisedPhone && $normalisedPhone === $normalisedAlternativePhone) {
            $errors[] = "Row {$rowNumber}: primary and alternative phone numbers must be different.";
        }

        foreach (array_filter([$normalisedPhone, $normalisedAlternativePhone]) as $number) {
            if (isset($phones[$number])) {
                $errors[] = "Row {$rowNumber}: phone number already appears on row {$phones[$number]}.";
            } elseif ($this->phoneExists($number)) {
                $errors[] = "Row {$rowNumber}: phone number is already registered.";
            } else {
                $phones[$number] = $rowNumber;
            }
        }

        $gender = $this->normaliseChoice($values['gender'] ?? null, ['male', 'female'], 'gender', $rowNumber, $errors);
        $maritalStatus = $this->normaliseChoice($values['marital_status'] ?? null, ['single', 'married', 'divorced', 'widowed'], 'marital_status', $rowNumber, $errors);
        $membershipStatus = $this->normaliseChoice($values['membership_status'] ?? 'member', ['visitor', 'new_convert', 'member', 'inactive'], 'membership_status', $rowNumber, $errors) ?: 'member';
        $scc = $this->normaliseChoice($values['scc'] ?? null, array_keys(Member::SCC_OPTIONS), 'scc', $rowNumber, $errors);

        if (! $scc && blank($values['scc'] ?? null)) {
            $errors[] = "Row {$rowNumber}: scc is required (use ola, olf, or olqp).";
        }

        $dateOfBirth = $this->normaliseDate($values['date_of_birth'] ?? null, 'date_of_birth', $rowNumber, $errors);
        $joinDate = $this->normaliseDate($values['join_date'] ?? null, 'join_date', $rowNumber, $errors);
        $marriageDate = $this->normaliseDate($values['date_of_marriage'] ?? null, 'date_of_marriage', $rowNumber, $errors);
        $children = $this->normaliseInteger($values['number_of_children'] ?? null, 'number_of_children', $rowNumber, $errors);
        $emergencyPhone = $this->string($values['emergency_contact_phone'] ?? null);

        if ($emergencyPhone) {
            $emergencyPhone = $this->normalisePhone($emergencyPhone, 'emergency_contact_phone', $rowNumber, $errors);
        }

        return [[
            'first_name' => $firstName,
            'other_name' => $this->string($values['other_name'] ?? null),
            'surname' => $surname,
            'email' => $email,
            'phone' => $normalisedPhone,
            'alternative_phone' => $normalisedAlternativePhone,
            'date_of_birth' => $dateOfBirth,
            'gender' => $gender,
            'nationality' => $this->string($values['nationality'] ?? null),
            'marital_status' => $maritalStatus,
            'occupation' => $this->string($values['occupation'] ?? null),
            'profession' => $this->string($values['profession'] ?? null),
            'address' => $this->string($values['address'] ?? null),
            'gps_address' => $this->string($values['gps_address'] ?? null),
            'join_date' => $joinDate,
            'membership_status' => $membershipStatus,
            'scc' => $scc,
            'mass_centre' => $this->string($values['mass_centre'] ?? null),
            'home_station' => $this->string($values['home_station'] ?? null),
            'is_baptized' => $this->normaliseBoolean($values['is_baptized'] ?? null),
            'is_confirmed' => $this->normaliseBoolean($values['is_confirmed'] ?? null),
            'first_holy_communion' => $this->normaliseBoolean($values['first_holy_communion'] ?? null),
            'church_marriage_status' => $this->string($values['church_marriage_status'] ?? null),
            'date_of_marriage' => $marriageDate,
            'father_name' => $this->string($values['father_name'] ?? null),
            'mother_name' => $this->string($values['mother_name'] ?? null),
            'spouse_name' => $this->string($values['spouse_name'] ?? null),
            'number_of_children' => $children,
            'children_names' => $this->string($values['children_names'] ?? null),
            'emergency_contact_name' => $this->string($values['emergency_contact_name'] ?? null),
            'emergency_contact_relationship' => $this->string($values['emergency_contact_relationship'] ?? null),
            'emergency_contact_phone' => $emergencyPhone,
            'notes' => $this->string($values['notes'] ?? null),
        ], $errors];
    }

    /**
     * @param  array<int, string>  $errors
     */
    private function normalisePhone(?string $value, string $field, int $rowNumber, array &$errors): ?string
    {
        if (! $value) {
            $errors[] = "Row {$rowNumber}: {$field} is required.";

            return null;
        }

        try {
            return PhoneNumber::normalize($value);
        } catch (\InvalidArgumentException $exception) {
            $errors[] = "Row {$rowNumber}: {$field} {$exception->getMessage()}";

            return null;
        }
    }

    private function phoneExists(string $number): bool
    {
        return Member::query()
            ->where('phone_normalized', $number)
            ->orWhere('alternative_phone_normalized', $number)
            ->exists();
    }

    /**
     * @param  array<int, string>  $allowed
     * @param  array<int, string>  $errors
     */
    private function normaliseChoice(mixed $value, array $allowed, string $field, int $rowNumber, array &$errors): ?string
    {
        $value = $this->string($value);

        if (! $value) {
            return null;
        }

        $value = Str::of($value)->lower()->replace(' ', '_')->toString();

        if (! in_array($value, $allowed, true)) {
            $errors[] = "Row {$rowNumber}: {$field} must be one of ".implode(', ', $allowed).'.';

            return null;
        }

        return $value;
    }

    /**
     * @param  array<int, string>  $errors
     */
    private function normaliseDate(mixed $value, string $field, int $rowNumber, array &$errors): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        try {
            if (is_numeric($value)) {
                return Carbon::instance(ExcelDate::excelToDateTimeObject((float) $value))->toDateString();
            }

            return Carbon::parse((string) $value)->toDateString();
        } catch (\Throwable) {
            $errors[] = "Row {$rowNumber}: {$field} must be a valid date (use YYYY-MM-DD).";

            return null;
        }
    }

    /**
     * @param  array<int, string>  $errors
     */
    private function normaliseInteger(mixed $value, string $field, int $rowNumber, array &$errors): ?int
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (filter_var($value, FILTER_VALIDATE_INT) === false || (int) $value < 0) {
            $errors[] = "Row {$rowNumber}: {$field} must be zero or a positive whole number.";

            return null;
        }

        return (int) $value;
    }

    private function normaliseBoolean(mixed $value): bool
    {
        return in_array(Str::lower((string) $value), ['1', 'yes', 'true', 'y'], true);
    }

    private function normaliseHeader(mixed $value): string
    {
        return Str::of((string) $value)
            ->trim()
            ->lower()
            ->replaceMatches('/[^a-z0-9]+/', '_')
            ->trim('_')
            ->toString();
    }

    /**
     * @param  array<string, string|int|float|null>  $values
     */
    private function isEmptyRow(array $values): bool
    {
        return collect($values)->every(fn ($value): bool => $value === null || $value === '');
    }

    private function string(mixed $value): ?string
    {
        $value = is_string($value) ? trim($value) : (is_scalar($value) ? trim((string) $value) : null);

        return $value === '' ? null : $value;
    }

    private function temporaryPassword(): string
    {
        // Secure but grouped so a member can type it easily from an SMS.
        return Str::upper(Str::random(5)).'-'.random_int(1000, 9999).'-'.Str::upper(Str::random(4));
    }
}
