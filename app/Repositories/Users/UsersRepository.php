<?php

namespace App\Repositories\Users;

// Interfaces
use App\Repositories\Users\Interfaces\UsersRepositoryInterface;

// Repositories
use App\Repositories\Abstracts\AbstractRepository;

class UsersRepository extends AbstractRepository implements UsersRepositoryInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }
}
