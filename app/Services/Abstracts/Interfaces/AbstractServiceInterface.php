<?php

namespace App\Services\Abstracts\Interfaces;

// Models
use App\Models\Interfaces\ModelInterface;

/**
 * @template TModel of ModelInterface
 */
interface AbstractServiceInterface
{
    /**
     * Creates a new entity with the given data.
     * @param array $data The data to create the entity with.
     * @return TModel
     */
    public function create(array $data): ModelInterface;

    /**
     * Updates an existing entity with the given data.
     * @param int $id The ID of the entity to update.
     * @param array $data The data to update the entity with.
     * @return TModel
     */
    public function update(int $id, array $data): ModelInterface;

    /**
     * Finds an entity by the given criteria.
     * @param array $criteria The criteria to find the entity by.
     * @return TModel|null
     */
    public function findOneBy(array $criteria): ?ModelInterface;
}
