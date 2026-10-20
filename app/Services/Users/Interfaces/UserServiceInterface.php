<?php

namespace App\Services\Users\Interfaces;

use App\Models\Interfaces\UserInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * Interface UserServiceInterface
 * @package App\Services\Users\Interfaces
 */
interface UserServiceInterface
{
    /**
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    // public function list(int $perPage): LengthAwarePaginator;

    /**
     * @param int $id
     * @return UserInterface|null
     */
    // public function find(int $id): ?UserInterface;

    /**
     * @param array $data
     * @return UserInterface|null
     */
    public function create(array $data): ?UserInterface;

    /**
     * @param int $id
     * @param array $data
     * @return UserInterface|null
     */
    // public function update(int $id, array $data): ?UserInterface;

    /**
     * @param int $id
     * @return bool|null
     */
    // public function delete(int $id): ?bool;
}
