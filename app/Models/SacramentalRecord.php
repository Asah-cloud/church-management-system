<?php

namespace App\Models;

use App\Support\SacramentProfileSynchronizer;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Detailed sacramental history, including optional certificate information.
 * Model events keep the three related yes/no profile indicators synchronised
 * whenever a record is created, edited, moved to another sacrament, or removed.
 */
class SacramentalRecord extends Model
{
    use HasFactory;

    public const SACRAMENTS = [
        'baptism' => 'Baptism',
        'confirmation' => 'Confirmation',
        'holy_communion' => 'First Holy Communion',
        'marriage' => 'Marriage',
        'ordination' => 'Ordination',
    ];

    protected $fillable = [
        'member_id',
        'sacrament',
        'date',
        'parish',
        'priest',
        'certificate_number',
        'certificate_path',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function getSacramentLabelAttribute(): string
    {
        return self::SACRAMENTS[$this->sacrament] ?? str($this->sacrament)->replace('_', ' ')->title()->toString();
    }

    /**
     * Capture both the current and previous sacrament on update. For example,
     * changing Baptism to Marriage may need to clear Baptized while leaving the
     * new Marriage record available in the detailed sacrament history.
     */
    protected static function booted(): void
    {
        static::saved(function (self $record): void {
            static::synchronizeMemberProfile($record, [
                $record->sacrament,
                $record->getOriginal('sacrament'),
            ]);
        });

        static::deleted(function (self $record): void {
            static::synchronizeMemberProfile($record, [$record->sacrament]);
        });
    }

    /** @param array<int, string|null> $sacraments */
    private static function synchronizeMemberProfile(self $record, array $sacraments): void
    {
        $member = $record->member()->first();

        if ($member) {
            SacramentProfileSynchronizer::synchronize($member, $sacraments);
        }
    }
}
