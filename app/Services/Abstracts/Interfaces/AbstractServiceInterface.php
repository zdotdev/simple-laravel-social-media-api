<?php

namespace App\Services\Abstracts\Interfaces;

// Models
use App\Models\Interfaces\ModelInterface;

interface AbstractServiceInterface
{
    public function create(array $data): ModelInterface;
}
