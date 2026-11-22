<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

// Interfaces
use App\Services\Users\Interfaces\UserServiceInterface;
use App\Services\VerificationStatus\Interfaces\VerificationStatusServiceInterface;

// Services
use App\Services\Users\UserService;
use App\Services\VerificationStatus\VerificationStatusService;

// Repository
use App\Repositories\Users\Interfaces\UsersRepositoryInterface;
use App\Repositories\VerificationStatus\Interfaces\VerificationStatusRepositoryInterface;


class ServiceServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->scoped(UserServiceInterface::class, fn () => new UserService(
            $this->app->make(UsersRepositoryInterface::class)
        ));

        $this->app->scoped(VerificationStatusServiceInterface::class, fn () => new VerificationStatusService(
            $this->app->make(UserServiceInterface::class),
            $this->app->make(VerificationStatusRepositoryInterface::class)
        ));
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
