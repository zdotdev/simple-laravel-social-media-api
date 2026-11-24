<?php

namespace App\Repositories\Users;

// Interfaces
use App\Repositories\Users\Interfaces\UsersRepositoryInterface;

// Repositories
use App\Repositories\Abstracts\AbstractRepository;

// Models
use App\Models\Interfaces\UserInterface;

class UsersRepository extends AbstractRepository implements UsersRepositoryInterface
{
    /**
     * Find a user by their UUID.
     *
     * @param string $id
     * @return UserInterface|null
     */
    public function findByUuid(string $id): ?UserInterface
    {
        return parent::find($id);
    }
}
