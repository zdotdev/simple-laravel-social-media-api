<?php

namespace App\Services\Users\Interfaces;

// Interfaces
use App\Services\Abstracts\Interfaces\AbstractServiceInterface;

// Interfaces
use App\Models\Interfaces\UserInterface;

// Utils
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * Interface UserServiceInterface
 * @package App\Services\Users\Interfaces
 */
interface UserServiceInterface extends AbstractServiceInterface
{
    /**
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function list(int $perPage): LengthAwarePaginator;

    /**
     * @param int $id
     * @return UserInterface|null
     */
    public function find(int $id): ?UserInterface;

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
