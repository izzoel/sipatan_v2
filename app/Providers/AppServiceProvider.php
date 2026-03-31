<?php

namespace App\Providers;

use App\Models\PostDisasterAssessment;
use App\Observers\PostDisasterAssessmentObserver;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;
use Laravel\Sanctum\PersonalAccessToken;
use Laravel\Sanctum\Sanctum;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Sanctum::usePersonalAccessTokenModel(PersonalAccessToken::class);
        Paginator::useBootstrapFour();

        // Register observers
        PostDisasterAssessment::observe(PostDisasterAssessmentObserver::class);
    }
}
