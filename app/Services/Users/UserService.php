<?php

namespace App\Services\Users;

// Models
use App\Models\Interfaces\UserInterface;

// Repositories
use App\Repositories\Users\Interfaces\UsersRepositoryInterface;

// Interfaces
use App\Services\Users\Interfaces\UserServiceInterface;

// Utils
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

// Exceptions
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\InternalErrorException;

class UserService implements UserServiceInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        private readonly UsersRepositoryInterface $usersRepository,
    )
    {
    }
}
