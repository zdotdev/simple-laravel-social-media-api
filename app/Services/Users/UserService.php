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

    /**
     * Summary of create a new user
     * @param array $data
     * @throws HttpException
     * @return UserInterface|null
     */
    public function create(array $data): ?UserInterface
    {
        try {
            return $this->usersRepository->create([
                'first_name' => $data['firstName'],
                'last_name' => $data['lastName'],
                'username' => $data['username'],
                'email' => $data['email'],
                'mobile_number' => $data['mobileNumber'],
                'password' => $data['password']
            ]);
        } catch (\Exception $e) {
            throw new HttpException(500, $e->getMessage());
        }
    }
}
