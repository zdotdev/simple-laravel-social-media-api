<?php

namespace App\Repositories\Users\Interfaces;

// Interfaces
use App\Models\Interfaces\UserInterface;
use App\Repositories\Abstracts\Interfaces\AbstractRepositoryInterface;

interface UsersRepositoryInterface extends AbstractRepositoryInterface
{
    /**
     * Find a user by their UUID.
     *
     * @param string $id
     * @return UserInterface|null
     */
    public function findByUuid(string $id): ?UserInterface;
}
