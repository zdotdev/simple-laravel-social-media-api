<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

// Interfaces
use App\Services\Users\Interfaces\UserServiceInterface;
use App\Services\Abstracts\Interfaces\AbstractServiceInterface;

// Services
use App\Services\Users\UserService;
use App\Services\Abstracts\AbstractService;

class ServiceServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(UserServiceInterface::class, UserService::class);
        $this->app->bind(AbstractServiceInterface::class, AbstractService::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
