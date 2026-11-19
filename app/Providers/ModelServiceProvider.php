<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

// Interfaces
use App\Models\Interfaces\UserInterface;
use App\Models\Interfaces\VerificationStatusInterface;


// Models
use App\Models\User;
use App\Models\VerificationStatus;

class ModelServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(UserInterface::class, User::class);
        $this->app->bind(VerificationStatusInterface::class, VerificationStatus::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
