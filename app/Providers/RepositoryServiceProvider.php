<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

// Interfaces
use App\Repositories\Abstracts\Interfaces\AbstractRepositoryInterface;
use App\Repositories\Users\Interfaces\UsersRepositoryInterface;

// Repositories
use App\Repositories\Abstracts\AbstractRepository;
use App\Repositories\Users\UsersRepository;

// Models
use App\Models\Interfaces\ModelInterface;
use App\Models\Interfaces\UserInterface;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->scoped(AbstractRepositoryInterface::class, fn () => new AbstractRepository(
            $this->app->make(ModelInterface::class)
        ));

        $this->app->scoped(UsersRepositoryInterface::class, fn () => new UsersRepository(
            $this->app->make(UserInterface::class)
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
