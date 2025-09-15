<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Domain\Repositories\UserRepositoryInterface;
use App\Infrastructure\Repositories\Eloquent\EloquentUserRepository;
use App\Domain\Repositories\TimeRecordRepositoryInterface;
use App\Infrastructure\Repositories\Eloquent\EloquentTimeRecordRepository;
use App\Domain\Services\CepServiceInterface;
use App\Infrastructure\Services\ViaCepService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(UserRepositoryInterface::class, EloquentUserRepository::class);
        $this->app->bind(TimeRecordRepositoryInterface::class, EloquentTimeRecordRepository::class);
        $this->app->bind(CepServiceInterface::class, ViaCepService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
