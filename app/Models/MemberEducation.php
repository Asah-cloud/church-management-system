<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MemberEducation extends Model
{
    use HasFactory;

    protected $table = 'member_educations';

    protected $fillable = [
        'member_id',
        'institution_name',
        'level',
        'field_of_study',
        'qualification_obtained',
        'professional_certifications',
        'start_year',
        'end_year',
        'is_completed',
        'notes',
    ];

    protected $casts = [
        'is_completed' => 'boolean',
    ];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }
}