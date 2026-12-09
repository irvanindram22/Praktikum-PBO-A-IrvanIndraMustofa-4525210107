<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\Contracts\PlayStationRepositoryInterface;
use App\Repositories\Eloquent\EloquentPlayStationRepository;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            PlayStationRepositoryInterface::class,
            EloquentPlayStationRepository::class
        );
    }

    public function boot(): void
    {
        //
    }
}
