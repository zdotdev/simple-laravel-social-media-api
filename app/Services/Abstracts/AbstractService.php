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
use Exception;

/**
 * @template TModel of ModelInterface
 */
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

    /**
     * Creates a new entity with the given data.
     * @param array $data The data to create the entity with.
     * @return TModel
     */
    public function create(array $data): ModelInterface
    {
        try {
            return $this->abstractRepository->create($data);
        } catch (Exception $e) {
            ThrowErrorHelper::throwErrorWithLogs(__METHOD__, $e->getMessage());
        }
    }

    /**
     * Updates an existing entity with the given data.
     * @param int $id The ID of the entity to update.
     * @param array $data The data to update the entity with.
     * @return TModel
     */
    public function update(int $id, array $data): ModelInterface
    {
        try {
            return $this->abstractRepository->update($id, $data);
        } catch (Exception $e) {
            ThrowErrorHelper::throwErrorWithLogs(__METHOD__, $e->getMessage());
        }
    }

    /**
     * Finds an entity by the given criteria.
     * @param array $criteria The criteria to find the entity by.
     * @return TModel|null
     */
    public function findOneBy(array $criteria): ?ModelInterface
    {
        try {
            return $this->abstractRepository->findOneBy($criteria);
        } catch (Exception $e) {
            ThrowErrorHelper::throwErrorWithLogs(__METHOD__, $e->getMessage());
        }
    }
}
