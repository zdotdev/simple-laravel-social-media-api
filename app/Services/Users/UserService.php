<?php

namespace App\Services\Users;

use App\Models\Interfaces\UserInterface;
use App\Services\Users\Interfaces\UserServiceInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\InternalErrorException;

class UserService implements UserServiceInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function create (array $data): ?UserInterface
    {
        try {
            $user = new \App\Models\User($data);

            $user->save();

            return $user;
        } catch (HttpException $e) {
            throw new HttpException($e->getStatusCode(), $e->getMessage());
        } catch (\Exception $e) {
            throw $e;
        }
    }
}
