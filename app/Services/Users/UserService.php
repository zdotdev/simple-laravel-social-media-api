<?php

namespace App\Services\Users;

// Interfaces
use App\Services\Users\Interfaces\UserServiceInterface;

// Services
use App\Services\Abstracts\AbstractService;

// Models
use App\Models\Interfaces\UserInterface;

// Repositories
use App\Repositories\Users\Interfaces\UsersRepositoryInterface;

class UserService extends AbstractService implements UserServiceInterface
{
    /**
     * @var UsersRepositoryInterface
     */
    protected UsersRepositoryInterface $usersRepository;

    public function __construct(UsersRepositoryInterface $usersRepository)
    {
        parent::__construct($usersRepository);
        $this->usersRepository = $usersRepository;
    }

    /**
     * Find a user by their UUID.
     *
     * @param string $uuid
     * @return UserInterface|null
     */
    public function findByUuid(string $uuid): ?UserInterface
    {
        return $this->usersRepository->findByUuid($uuid);
    }
}
