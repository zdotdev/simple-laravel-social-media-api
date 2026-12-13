<?php

namespace App\Services\Users\Interfaces;

// Interfaces
use App\Services\Abstracts\Interfaces\AbstractServiceInterface;


// Models
use App\Models\Interfaces\UserInterface;
use App\Models\User;

// Utils
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * Interface UserServiceInterface
 * @package App\Services\Users\Interfaces
 */
interface UserServiceInterface extends AbstractServiceInterface
{
    /**
     * Find a user by their UUID.
     *
     * @param string $uuid
     * @return UserInterface|null
     */
    public function findByUuid(string $uuid): ?UserInterface;

    public function findByEitherEmailOrUsername(string $emailOrUsername): ?UserInterface;

    public function validateUserCredentials(string $emailOrUsername, string $password): UserInterface;
}
