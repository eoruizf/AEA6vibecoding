<?php

namespace App\Models;

use Database\Factories\AdoptionRequestFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AdoptionRequest extends Model
{
    /** @use HasFactory<AdoptionRequestFactory> */
    use HasFactory;

    public const STATUS_PENDING = 'pending';

    public const STATUS_ACCEPTED = 'accepted';

    public const STATUS_REJECTED = 'rejected';

    public const STATUS_COMPLETED = 'completed';

    public const STATUSES = [
        self::STATUS_PENDING,
        self::STATUS_ACCEPTED,
        self::STATUS_REJECTED,
        self::STATUS_COMPLETED,
    ];

    protected $fillable = [
        'user_id',
        'adoption_dog_id',
        'status',
        'message',
        'owner_confirmed_at',
        'applicant_confirmed_at',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'owner_confirmed_at' => 'datetime',
            'applicant_confirmed_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function adoptionDog(): BelongsTo
    {
        return $this->belongsTo(AdoptionDog::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_ACCEPTED => 'Aceptada',
            self::STATUS_REJECTED => 'Rechazada',
            self::STATUS_COMPLETED => 'Completada',
            default => 'Pendiente',
        };
    }

    public function getStatusClassAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_ACCEPTED => 'badge-ok',
            self::STATUS_REJECTED => 'badge-red',
            self::STATUS_COMPLETED => 'badge-ok',
            default => 'badge-warn',
        };
    }
}
