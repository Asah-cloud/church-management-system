<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * A child/dependent saved in a family record without a phone number or portal
 * account. This covers newborn children while keeping them visible in family
 * summaries and printable profile information.
 */
class FamilyDependent extends Model
{
    use HasFactory;

    protected $fillable = [
        'parent_member_id',
        'first_name',
        'other_name',
        'surname',
        'relationship',
        'date_of_birth',
        'gender',
        'notes',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
    ];

    public function parent()
    {
        return $this->belongsTo(Member::class, 'parent_member_id');
    }

    public function getFullNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->other_name} {$this->surname}");
    }
}
