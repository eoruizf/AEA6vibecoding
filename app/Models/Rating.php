<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Rating extends Model
{
    public const VERIFICATION_COMMUNITY = 'community';

    public const VERIFICATION_COMPLETED_ADOPTION = 'completed_adoption';

    protected $fillable = [
        'rater_id',
        'score',
        'comment',
        'verification_type',
    ];

    protected function casts(): array
    {
        return [
            'score' => 'integer',
        ];
    }

    public function rater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'rater_id');
    }

    public function rateable(): MorphTo
    {
        return $this->morphTo();
    }

    public static function verificationTypeFor(Model $rateable): string
    {
        return $rateable instanceof User
            ? self::VERIFICATION_COMPLETED_ADOPTION
            : self::VERIFICATION_COMMUNITY;
    }

    public function getVerificationTypeLabelAttribute(): string
    {
        return match ($this->verification_type) {
            self::VERIFICATION_COMPLETED_ADOPTION => 'Adopción completada',
            default => 'Reseña de la comunidad',
        };
    }
}
