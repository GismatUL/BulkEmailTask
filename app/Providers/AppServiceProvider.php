<?php

namespace App\Providers;

use App\Domain\Segments\UserSegmentRepository;
use App\Infrastructure\Persistence\Eloquent\UserSegmentRepositoryEloquent;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            UserSegmentRepository::class,
            UserSegmentRepositoryEloquent::class);

        $this->app->bind(
            \App\Domain\Segments\SegmentRepository::class,
            \App\Infrastructure\Persistence\Eloquent\SegmentRepositoryEloquent::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        RateLimiter::for('emails', fn () =>
            [ Limit::perMinute((int) config('mailpipe.rate_per_min', 1000)) ]
        );
    }
}
