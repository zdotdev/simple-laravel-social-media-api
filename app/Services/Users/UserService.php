<?php

namespace App\Services\Users;

// Models
use App\Models\Interfaces\UserInterface;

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
    public function __construct()
    {
        //
    }

    public function list (int $perPage): LengthAwarePaginator
    {
        try {
            return \App\Models\User::paginate($perPage);
        } catch (HttpException $e) {
            throw new HttpException($e->getStatusCode(), $e->getMessage());
        } catch (\Exception $e) {
            throw $e;
        }
    }

    public function find (int $id): ?UserInterface
    {
        try {
            return \App\Models\User::find($id);
        } catch (HttpException $e) {
            throw new HttpException($e->getStatusCode(), $e->getMessage());
        } catch (\Exception $e) {
            throw $e;
        }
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
