<?php

namespace App\Models;

use Filament\Models\Contracts\FilamentUser; // Lets Filament know this model can be checked for panel access
use Filament\Panel;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

/**
 * Parish staff account used for the Filament administration panel.
 *
 * Every permission helper below is a business rule rather than a UI shortcut:
 * Filament resources call them to ensure staff only see and change data that
 * belongs to their role. A staff account has one role for clear accountability.
 */
class User extends Authenticatable implements FilamentUser
{
    use HasRoles, Notifiable;

    public const ROLE_SOFTWARE_DEVELOPER = 'Software Developer';

    public const ROLE_ADMIN = 'Admin';

    public const ROLE_PASTOR = 'Pastor';

    public const ROLE_FINANCE = 'Finance Person';

    public const ROLE_SOCIETY_SECRETARY = 'Society Secretary';

    public const ROLE_STAFF = 'Staff';

    /**
     * Every role that is permitted to sign in to the parish staff panel.
     * Members use the separate member portal and must never receive panel access.
     */
    public const PANEL_ROLES = [
        self::ROLE_SOFTWARE_DEVELOPER,
        self::ROLE_ADMIN,
        self::ROLE_PASTOR,
        self::ROLE_FINANCE,
        self::ROLE_SOCIETY_SECRETARY,
        self::ROLE_STAFF,
    ];

    protected $fillable = [
        'name',
        'email',
        'password',
        'assigned_society_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Determines whether this user is allowed into a given Filament panel.
     * Only staff-facing roles get in — regular "Member" role is blocked,
     * since members will eventually get their own separate portal instead.
     */
    public function canAccessPanel(Panel $panel): bool
    {
        return $this->hasAnyRole(self::PANEL_ROLES);
    }

    /**
     * Technical and full parish-administration access.
     */
    public function canAdministerPanel(): bool
    {
        return $this->hasAnyRole([
            self::ROLE_SOFTWARE_DEVELOPER,
            self::ROLE_ADMIN,
        ]);
    }

    public function isSoftwareDeveloper(): bool
    {
        return $this->hasRole(self::ROLE_SOFTWARE_DEVELOPER);
    }

    public function isSocietySecretary(): bool
    {
        return $this->hasRole(self::ROLE_SOCIETY_SECRETARY);
    }

    public function canManageStaffAccounts(): bool
    {
        return $this->canAdministerPanel();
    }

    /**
     * Staff may maintain members but cannot delete them or administer other
     * staff accounts; those higher-risk actions are Admin/Developer only.
     */
    public function canManageMembers(): bool
    {
        return $this->hasAnyRole([
            self::ROLE_SOFTWARE_DEVELOPER,
            self::ROLE_ADMIN,
            self::ROLE_STAFF,
        ]);
    }

    /**
     * Society Secretaries can see the member list only when an administrator
     * assigns their specific society. Their resource query applies that scope.
     */
    public function canViewMembers(): bool
    {
        return $this->canManageMembers()
            || $this->hasRole(self::ROLE_PASTOR)
            || ($this->isSocietySecretary() && filled($this->assigned_society_id));
    }

    public function canViewMember(Member $member): bool
    {
        return $this->canManageMembers() || $this->hasRole(self::ROLE_PASTOR);
    }

    public function canReviewMembers(): bool
    {
        return $this->canManageMembers();
    }

    public function canDeleteMembers(): bool
    {
        return $this->canAdministerPanel();
    }

    public function canManageDonations(): bool
    {
        return $this->hasAnyRole([
            self::ROLE_SOFTWARE_DEVELOPER,
            self::ROLE_ADMIN,
            self::ROLE_FINANCE,
        ]);
    }

    public function canViewParishReports(): bool
    {
        return $this->hasAnyRole([
            self::ROLE_SOFTWARE_DEVELOPER,
            self::ROLE_ADMIN,
            self::ROLE_PASTOR,
        ]);
    }

    public function canViewServiceRecords(): bool
    {
        return $this->canViewParishReports()
            || ($this->isSocietySecretary() && filled($this->assigned_society_id));
    }

    public function canManageSocietyServiceNotes(): bool
    {
        return $this->canAdministerPanel()
            || ($this->isSocietySecretary() && filled($this->assigned_society_id));
    }

    public function canManageAnnouncements(): bool
    {
        return $this->hasAnyRole([
            self::ROLE_SOFTWARE_DEVELOPER,
            self::ROLE_ADMIN,
            self::ROLE_PASTOR,
        ]);
    }

    public function canManageDevotions(): bool
    {
        return $this->canManageAnnouncements();
    }

    public function canSendSmsAnnouncements(): bool
    {
        return $this->canAdministerPanel();
    }

    public function canManageMemberCommunication(): bool
    {
        return $this->hasAnyRole([
            self::ROLE_SOFTWARE_DEVELOPER,
            self::ROLE_ADMIN,
            self::ROLE_PASTOR,
            self::ROLE_STAFF,
        ]);
    }

    /**
     * An Administrator can create every operational role, but only a Software
     * Developer can create or promote another Software Developer account.
     * One role is assigned to each staff account to keep access unambiguous.
     *
     * @return array<int, string>
     */
    public function assignableRoleNames(): array
    {
        return $this->isSoftwareDeveloper()
            ? self::PANEL_ROLES
            : [
                self::ROLE_ADMIN,
                self::ROLE_PASTOR,
                self::ROLE_FINANCE,
                self::ROLE_SOCIETY_SECRETARY,
                self::ROLE_STAFF,
            ];
    }

    public function assignedSociety()
    {
        return $this->belongsTo(Society::class, 'assigned_society_id');
    }

    public function feedbackResponses()
    {
        return $this->hasMany(MemberFeedback::class, 'responded_by');
    }

    public function supportTicketReplies()
    {
        return $this->hasMany(SupportTicketReply::class);
    }

    public function smsBroadcasts()
    {
        return $this->hasMany(SmsBroadcast::class, 'sent_by');
    }

    public function reviewedDonationRequests()
    {
        return $this->hasMany(DonationRequest::class, 'reviewed_by');
    }
}
