<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

// Interfaces
use App\Repositories\Abstracts\Interfaces\AbstractRepositoryInterface;
use App\Repositories\Users\Interfaces\UsersRepositoryInterface;
use App\Repositories\VerificationStatus\Interfaces\VerificationStatusRepositoryInterfaces;

// Repositories
use App\Repositories\Abstracts\AbstractRepository;
use App\Repositories\Users\UsersRepository;
use App\Repositories\VerificationStatus\VerificationStatusRepository;

// Models
use App\Models\Interfaces\ModelInterface;
use App\Models\Interfaces\UserInterface;
use App\Models\Interfaces\VerificationStatusInterface;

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

        $this->app->scoped(VerificationStatusRepositoryInterfaces::class, fn () => new VerificationStatusRepository(
            $this->app->make(VerificationStatusInterface::class)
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
