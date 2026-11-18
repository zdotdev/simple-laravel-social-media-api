<?php

namespace App\Repositories\Abstracts;

// Interfaces
use App\Repositories\Abstracts\Interfaces\AbstractRepositoryInterface;
use App\Models\Interfaces\ModelInterface;

// Classes
use ReflectionClass;

// Utils
use App\helpers\Logs\ConsoleLogHelper;
use App\Helpers\Errors\ThrowErrorHelper;
use Illuminate\Database\Eloquent\Collection;
use Throwable;

class AbstractRepository implements AbstractRepositoryInterface
{

    /**
     * @var ModelInterface|\Illuminate\Database\Eloquent\Model
     */
    protected ModelInterface $model;

    /**
     * Create a new class instance.
     * @param ModelInterface $model
     */
    public function __construct(ModelInterface $model)
    {
        $this->model = $model;
    }

    /**
     * Summary of create a model instance with the given data.
     * @param array $data
     * @return ModelInterface|null
     */
    public function create(array $data): ?ModelInterface
    {
        try {
            return $this->model->create($data);
        } catch (Throwable $e) {
            $this->throwError($e->getMessage());
        }
    }

    /**
     * Summary of update or create a model instance with the given data.
     * @param array $attributes
     * @param array $values
     * @return ModelInterface|null
     */
    public function updateOrCreate(array $attributes, array $values): ?ModelInterface
    {
        try {
            return $this->model->updateOrCreate($attributes, $values);
        } catch (Throwable $e) {
            $this->throwError($e->getMessage());
        }
    }

    /**
     * Summary of get all model instances.
     * @return Collection
     */
    public function all(): ?Collection
    {
        try {
            return $this->model->all();
        } catch (Throwable $e) {
            $this->throwError($e->getMessage());
        }
    }

    /**
     * Summary of update a model instance with the given data.
     * @param ModelInterface|int $model
     * @param array $data
     * @return ModelInterface|null
     */
    public function update(ModelInterface|int $model, array $data): ?ModelInterface
    {
        try {
            $modelClass = get_class($this->model);
            if (!$model instanceof $modelClass) {
                $model = $this->find($model);
            }
            if ($model) {
                /** @var ModelInterface|\Illuminate\Database\Eloquent\Model $model */
                $model->update($this->separateFillable($model, $data));

                return $model;
            } else {
                $this->throwError('Model not found for update.');
            }
        } catch (Throwable $e) {
            $this->throwError($e->getMessage());
        }
    }

    /**
     * Summary of update a model instance with the given data without applying global scopes.
     * @param ModelInterface|int $model
     * @param array $data
     * @return ModelInterface|null
     */
    public function updateWithoutGlobalScopes(ModelInterface|int $model, array $data): ?ModelInterface
    {
        try {
            $modelClass = (new ReflectionClass($this->model))->getName();
            if (!$model instanceof $modelClass) {
                $model = $this->findWithoutGlobalScope($model);
            }

            if ($model) {
                /** @var ModelInterface|\Illuminate\Database\Eloquent\Model $model */
                $model->update($this->separateFillable($model, $data));
                return $model;
            } else {
                $this->throwError('Model not found for update without global scopes.');
            }
        } catch (Throwable $e) {
            $this->throwError($e->getMessage());
        }
    }

    /**
     * Find a model instance by its ID.
     * @param int $id
     * @return ModelInterface|null
     */
    public function find(int $id): ?ModelInterface
    {
        return $this->model->find($id);
    }

    /**
     * Find a model instance by the given criteria.
     * @param array $criteria
     * @return ModelInterface|null
     */
    public function findOneBy(array $criteria): ?ModelInterface
    {
        try {
            return $this->model->where($criteria)->first();
        } catch (Throwable $e) {
            $this->throwError($e->getMessage());
        }
    }

    public function findByIds(array $ids): Collection
    {
        return $this->model->whereIn('id', $ids)->get();
    }

    public function findWithoutGlobalScope(int $id): ?ModelInterface
    {
        return $this->model->withoutGlobalScopes()->find($id);
    }

    /**
     * Delete a model instance by its ID.
     * @param int $id
     * @return bool|null
     */
    public function delete(int $id): ?bool
    {
        try {
            $model = $this->find($id);

            if ($model) {
                return $this->model->delete();
            } else {
                $this->throwError('Model not found for deletion.');
            }
        } catch (Throwable $e) {
            $this->throwError($e->getMessage());
        }
    }

    /**
     * Delete a model instance by its ID without applying global scopes.
     * @param int $id
     * @return bool|null
     */
    public function deleteWithoutGlobalScopes(int $id): ?bool
    {
        try {
            $model = $this->findWithoutGlobalScope($id);

            if ($model) {
                /** @var ModelInterface|\Illuminate\Database\Eloquent\Model $model */
                return $model->delete();
            } else {
                $this->throwError('Model not found for deletion without global scopes.');
            }
        } catch (Throwable $e) {
            $this->throwError($e->getMessage());
        }
    }

    /**
     * Separate the fillable attributes from the given data array.
     * @param ModelInterface $model
     * @param array $data
     * @return array
     */
    private function separateFillable(ModelInterface $model, array $data): array
    {
        /** @var ModelInterface|\Illuminate\Database\Eloquent\Model $model */
        $fillable = $model->getFillable();
        $onlyFillable = array();
        foreach ($fillable as $attribute) {
            if (array_key_exists($attribute, $data)) {
                $onlyFillable[$attribute] = $data[$attribute];
            }
        }

        return $onlyFillable;
    }

    /**
     * Summary of throwError
     * Throws an exception with the given error message and logs it to the console.
     * @param string $message
     * @throws \Exception
     * @return never
     */
    private function throwError(string $message): void
    {
        ConsoleLogHelper::consoleLog('Abstract Repository', $message);
        ThrowErrorHelper::throwError($message);
    }
}
