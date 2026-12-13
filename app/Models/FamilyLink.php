<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * A consent-based connection from one member (the head) to another portal
 * member or a phone-number invitation waiting for registration. The related
 * member can be null until FamilyLinkMatcher finds a future registration.
 */
class FamilyLink extends Model
{
    use HasFactory;

    protected $fillable = [
        'head_member_id',
        'related_member_id',
        'invited_name',
        'invited_phone',
        'relationship',
        'confirmed_by_head',
        'confirmed_by_invitee',
    ];

    protected $casts = [
        'confirmed_by_head' => 'boolean',
        'confirmed_by_invitee' => 'boolean',
    ];

    public function head()
    {
        return $this->belongsTo(Member::class, 'head_member_id');
    }

    public function relatedMember()
    {
        return $this->belongsTo(Member::class, 'related_member_id');
    }

    /**
     * A link is complete only when both sides have acknowledged it. The head
     * confirms by creating it; the invitee confirms from their Family page.
     */
    public function getIsFullyConfirmedAttribute(): bool
    {
        return $this->confirmed_by_head && $this->confirmed_by_invitee;
    }
}
