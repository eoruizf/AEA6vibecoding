<?php

namespace App\Models\Concerns;

use App\Models\Rating;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;

trait HasRatings
{
    public static function bootHasRatings(): void
    {
        static::deleting(function (Model $model): void {
            $model->ratings()->delete();
        });
    }

    public function ratings(): MorphMany
    {
        return $this->morphMany(Rating::class, 'rateable');
    }
}
