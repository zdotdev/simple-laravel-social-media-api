<?php

namespace App\Helpers\Errors;

class ThrowErrorHelper
{
    public static function throwError(string $message): void
    {
        throw new \Exception($message);
    }
}
