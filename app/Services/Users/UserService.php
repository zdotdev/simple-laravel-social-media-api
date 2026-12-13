<?php

namespace App\Services\Users;

// Interfaces
use App\Services\Users\Interfaces\UserServiceInterface;

// Services
use App\Services\Abstracts\AbstractService;

// Models
use App\Models\Interfaces\UserInterface;
use App\Models\User;

// Repositories
use App\Repositories\Users\Interfaces\UsersRepositoryInterface;

// Utilities
use Illuminate\Support\Facades\Validator;
use App\Exceptions\UserNotFound;
use Illuminate\Support\Facades\Hash;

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

    public function findByEitherEmailOrUsername(string $emailOrUsername): ?UserInterface
    {
        if($this->isEmail($emailOrUsername)){
            return $this->findOneBy(['email' => $emailOrUsername]);
        }

        return $this->findOneBy(['username' => $emailOrUsername]);
    }

    private function isEmail(mixed $input): bool
    {
        return Validator::make(
            ['input' => trim($input)],
            ['input' => 'required|email:rfc'] // or 'email:rfc,dns'
        )->passes();
    }

    public function validateUserCredentials(string $emailOrUsername, string $password): UserInterface
    {
        $user = $this->findByEitherEmailOrUsername($emailOrUsername);

        if ($user === null || !Hash::check($password, $user->password)){
            throw new UserNotFound('Invalid Username, Email, or Password.');
        }

        return $user;
    }
}
