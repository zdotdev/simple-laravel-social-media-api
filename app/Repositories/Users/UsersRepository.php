<?php

namespace App\Repositories\Users;

// Interfaces
use App\Repositories\Users\Interfaces\UsersRepositoryInterface;

// Repositories
use App\Repositories\Abstracts\AbstractRepository;

// Models
use App\Models\Interfaces\UserInterface;

// Utils
use App\Helpers\Errors\ThrowErrorHelper;
use Throwable;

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
        try {
            return parent::find($id);
        } catch (Throwable $e) {
            ThrowErrorHelper::throwErrorWithLogs(__METHOD__, $e);
        }
    }
}
