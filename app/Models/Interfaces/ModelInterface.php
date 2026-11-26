<?php

namespace App\Models\Interfaces;

interface ModelInterface
{
    /** @return bool */
    public function update(array $attributes = [], array $options = []);

    /** @return bool|null */
    public function delete();

    /** @return array<string> */
    public function getFillable();
}
