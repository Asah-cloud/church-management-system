<?php

namespace App\Models;

use App\Support\PhoneNumber;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;

/**
 * The authenticated parish-member record.
 *
 * This model is deliberately separate from User, which represents staff in
 * Filament. It owns the personal profile, portal login, parish affiliations,
 * family data, donation history, and the member-facing relationships.
 */
class Member extends Authenticatable
{
    use HasFactory, Notifiable;

    // The selected SCC controls the prefix of the member's Parish ID. A member
    // can choose only one SCC; their permanent global ID remains unchanged.
    public const SCC_OPTIONS = [
        'ola' => 'Our Lady of Apostles',
        'olf' => 'Our Lady of Fatima',
        'olqp' => 'Our Lady Queen of Peace',
    ];

    private const SCC_PARISH_ID_PREFIXES = [
        'ola' => 'OLA',
        'olf' => 'OLF',
        'olqp' => 'OLQP',
    ];

    protected $fillable = [
        'parish_id',
        'global_member_id',
        'first_name',
        'other_name',
        'surname',
        'email',
        'phone',
        'phone_normalized',
        'alternative_phone',
        'alternative_phone_normalized',
        'password',
        'must_change_password',
        'date_of_birth',
        'gender',
        'nationality',
        'marital_status',
        'occupation',
        'profession',
        'address',
        'gps_address',
        'membership_status',
        'needs_review',
        'review_notes',
        'profile_reviewed_at',
        'profile_reviewed_by',
        'join_date',
        'photo',
        'notes',
        'scc',
        'mass_centre',
        'home_station',
        'is_baptized',
        'is_confirmed',
        'first_holy_communion',
        'church_marriage_status',
        'date_of_marriage',
        'father_name',
        'mother_name',
        'spouse_name',
        'number_of_children',
        'children_names',
        'emergency_contact_name',
        'emergency_contact_relationship',
        'emergency_contact_phone',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'join_date' => 'date',
        'password' => 'hashed',
        'must_change_password' => 'boolean',
        'needs_review' => 'boolean',
        'email_verified_at' => 'datetime',
        'profile_reviewed_at' => 'datetime',
        'is_baptized' => 'boolean',
        'is_confirmed' => 'boolean',
        'first_holy_communion' => 'boolean',
        'date_of_marriage' => 'date',
    ];

    /**
     * Assign the permanent system-wide ID and the SCC-based Parish ID.
     */
    /**
     * Assign IDs at creation time and replace only the SCC-based Parish ID
     * when a member moves to a different recognised community.
     */
    protected static function booted(): void
    {
        static::creating(function (Member $member) {
            if (! $member->global_member_id) {
                $member->global_member_id = static::generateGlobalMemberId();
            }

            if (! $member->parish_id) {
                $member->parish_id = static::generateParishId($member->scc);
            }
        });

        static::updating(function (Member $member) {
            // Moving to another recognised SCC assigns an ID in that SCC's
            // sequence. The global member ID never changes.
            if ($member->isDirty('scc') && static::hasSupportedScc($member->scc)) {
                $member->parish_id = static::generateParishId($member->scc);
            }
        });
    }

    /**
     * Store member contact numbers consistently, no matter whether they are
     * entered by a member, an administrator, or an import script.
     */
    protected function phone(): Attribute
    {
        return Attribute::make(
            set: fn (?string $value): array => $this->normalizedPhoneAttributes('phone', $value),
        );
    }

    protected function alternativePhone(): Attribute
    {
        return Attribute::make(
            set: fn (?string $value): array => $this->normalizedPhoneAttributes('alternative_phone', $value),
        );
    }

    /**
     * @return array<string, string|null>
     */
    private function normalizedPhoneAttributes(string $column, ?string $value): array
    {
        if (blank($value)) {
            return [
                $column => null,
                "{$column}_normalized" => null,
            ];
        }

        $normalized = PhoneNumber::normalize($value);

        return [
            $column => $normalized,
            "{$column}_normalized" => $normalized,
        ];
    }

    /**
     * Builds the next SCC-specific Parish ID for the current year.
     * Examples: OLA-2026-0001, OLF-2026-0001, OLQP-2026-0001.
     */
    protected static function generateParishId(?string $scc): string
    {
        $prefix = static::SCC_PARISH_ID_PREFIXES[$scc] ?? 'OLQP';

        return static::generateSequentialId('parish_id', "{$prefix}-".now()->year, 4);
    }

    /**
     * Builds a permanent system-wide ID, e.g. MEM-2026-000001.
     */
    protected static function generateGlobalMemberId(): string
    {
        return static::generateSequentialId('global_member_id', 'MEM-'.now()->year, 6);
    }

    protected static function hasSupportedScc(?string $scc): bool
    {
        return is_string($scc) && array_key_exists($scc, static::SCC_OPTIONS);
    }

    /**
     * @param  'parish_id'|'global_member_id'  $column
     */
    /**
     * Generate the next ID while holding a database lock on the last matching
     * row. The lock prevents two concurrent registrations from receiving the
     * same sequence number.
     */
    private static function generateSequentialId(string $column, string $prefix, int $padding): string
    {
        return DB::transaction(function () use ($column, $prefix, $padding) {
            $lastMember = static::query()
                ->where($column, 'like', "{$prefix}-%")
                ->lockForUpdate()
                ->orderByDesc($column)
                ->first();

            $nextNumber = $lastMember
                ? ((int) substr((string) $lastMember->{$column}, -$padding)) + 1
                : 1;

            return sprintf("%s-%0{$padding}d", $prefix, $nextNumber);
        });
    }

    public function getSccLabelAttribute(): ?string
    {
        return static::SCC_OPTIONS[$this->scc] ?? $this->scc;
    }

    public function getFullNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->other_name} {$this->surname}");
    }

    public function educations()
    {
        return $this->hasMany(MemberEducation::class);
    }

    public function societies()
    {
        return $this->belongsToMany(Society::class, 'member_society')
            ->withPivot(['membership_number', 'position_held', 'date_started', 'date_ended', 'is_current'])
            ->withTimestamps();
    }

    public function societyServiceNotes()
    {
        return $this->hasMany(SocietyServiceNote::class);
    }

    public function committees()
    {
        return $this->belongsToMany(Committee::class, 'member_committee')
            ->withPivot(['date_started', 'date_ended', 'is_current'])
            ->withTimestamps();
    }

    public function ministries()
    {
        return $this->belongsToMany(Ministry::class, 'member_ministry')
            ->withPivot(['date_started', 'date_ended', 'is_current'])
            ->withTimestamps();
    }

    public function ministryServiceNotes()
    {
        return $this->hasMany(MinistryServiceNote::class);
    }

    public function sacramentalRecords()
    {
        return $this->hasMany(SacramentalRecord::class);
    }

    public function donations()
    {
        return $this->hasMany(Donation::class);
    }

    public function donationRequests()
    {
        return $this->hasMany(DonationRequest::class);
    }

    public function familyLinksAsHead()
    {
        return $this->hasMany(FamilyLink::class, 'head_member_id');
    }

    public function familyLinksAsRelated()
    {
        return $this->hasMany(FamilyLink::class, 'related_member_id');
    }

    public function familyDependents()
    {
        return $this->hasMany(FamilyDependent::class, 'parent_member_id');
    }

    public function reviewedBy()
    {
        return $this->belongsTo(User::class, 'profile_reviewed_by');
    }

    /**
     * Feedback that this member has sent from the self-service portal.
     */
    public function feedback()
    {
        return $this->hasMany(MemberFeedback::class);
    }

    /**
     * Private messages between this member and parish staff.
     */
    public function supportTickets()
    {
        return $this->hasMany(SupportTicket::class);
    }
}
