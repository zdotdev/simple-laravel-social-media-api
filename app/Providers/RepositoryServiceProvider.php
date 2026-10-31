<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

// Interfaces
use App\Repositories\Abstracts\Interfaces\AbstractRepositoryInterface;
use App\Repositories\Users\Interfaces\UsersRepositoryInterface;

// Repositories
use App\Repositories\Abstracts\AbstractRepository;
use App\Repositories\Users\UsersRepository;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(AbstractRepositoryInterface::class, AbstractRepository::class);
        $this->app->bind(UsersRepositoryInterface::class, UsersRepository::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
