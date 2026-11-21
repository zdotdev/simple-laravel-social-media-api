<?php

namespace App\Services\Abstracts;

// Models
use App\Models\Interfaces\ModelInterface;

// Repositories
use App\Repositories\Abstracts\Interfaces\AbstractRepositoryInterface;

// Interfaces
use App\Services\Abstracts\Interfaces\AbstractServiceInterface;

// Utils
use App\Helpers\Errors\ThrowErrorHelper;

class AbstractService implements AbstractServiceInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        private readonly AbstractRepositoryInterface $abstractRepository
    )
    {
        //
    }

    public function create(array $data): ModelInterface
    {
        try {
            return $this->abstractRepository->create($data);
        } catch (\Exception $e) {
            ThrowErrorHelper::throwErrorWithLogs(__METHOD__, $e->getMessage());
        }
    }
}
