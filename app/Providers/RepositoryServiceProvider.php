<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

// Interfaces
use App\Repositories\Users\Interfaces\UsersRepositoryInterface;
use App\Repositories\VerificationStatus\Interfaces\VerificationStatusRepositoryInterface;

// Repositories
use App\Repositories\Users\UsersRepository;
use App\Repositories\VerificationStatus\VerificationStatusRepository;

// Models
use App\Models\Interfaces\UserInterface;
use App\Models\Interfaces\VerificationStatusInterface;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->scoped(UsersRepositoryInterface::class, fn () => new UsersRepository(
            $this->app->make(UserInterface::class)
        ));

        $this->app->scoped(VerificationStatusRepositoryInterface::class, fn () => new VerificationStatusRepository(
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
