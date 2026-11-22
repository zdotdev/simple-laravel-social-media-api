<?php

namespace App\Repositories\Abstracts\Interfaces;

use App\Models\Interfaces\ModelInterface;
use Illuminate\Database\Eloquent\Collection;

interface AbstractRepositoryInterface
{
    /**
     * @param array $data
     * @return ModelInterface|null
     */
    public function create(array $data): ?ModelInterface;

    /**
     * @return Collection
     */
    public function all(): ?Collection;

    /**
     * @param int|ModelInterface $model
     * @param array $data
     * @return ModelInterface|null
     */
    public function update(ModelInterface|int $model, array $data): ?ModelInterface;

    /**
     * @param int|ModelInterface $model
     * @param array $data
     * @return ModelInterface|null
     */
    public function updateWithoutGlobalScopes(ModelInterface|int $model, array $data): ?ModelInterface;

    /**
     * @param int $id
     * @return ModelInterface|null
     */
    public function find(string|int $id): ?ModelInterface;

    /**
     * @param array $criteria
     * @return ModelInterface|null
     */
    public function findOneBy(array $criteria): ?ModelInterface;

    /**
     * @param array $ids
     * @return Collection
     */
    public function findByIds(array $ids): Collection;

    /**
     * @param int $id
     * @return ModelInterface|null
     */
    public function findWithoutGlobalScope(int $id): ?ModelInterface;

    /**
     * @param string|int $id
     * @return bool|null
     */
    public function delete(string|int $id): ?bool;

    /**
     * @param int $id
     * @return bool|null
     */
    public function deleteWithoutGlobalScopes(int $id): ?bool;
}
