<?php

namespace App\Providers;

use App\Models\AdoptionDog;
use App\Models\Dog;
use App\Models\Event;
use App\Models\Park;
use App\Models\User;
use App\Models\VeterinaryCenter;
use App\Policies\RatingPolicy;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();
        Gate::define('rate', [RatingPolicy::class, 'rate']);

        Relation::enforceMorphMap([
            'adoption_dog' => AdoptionDog::class,
            'event' => Event::class,
            'dog' => Dog::class,
            'park' => Park::class,
            'veterinary_center' => VeterinaryCenter::class,
            'user' => User::class,
        ]);
    }
}
