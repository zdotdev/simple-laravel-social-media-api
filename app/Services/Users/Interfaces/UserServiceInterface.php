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
    public function create(array $data): ?UserInterface;
}
