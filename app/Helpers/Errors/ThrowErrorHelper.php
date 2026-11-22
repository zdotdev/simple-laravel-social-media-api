<?php

namespace App\Helpers\Errors;

// Utils
use App\helpers\Logs\ConsoleLogHelper;
use Throwable;
use Exception;

class ThrowErrorHelper
{
    public static function throwError(string|Throwable $error): never
    {
        throw $error instanceof Throwable ? $error : new Exception($error);
    }

    public static function throwErrorWithLogs(string $origin, string|Throwable $error): never
    {
        $message = $error instanceof Throwable ? $error->getMessage() : $error;

        ConsoleLogHelper::consoleLog($origin, $message);
        self::throwError($error);
    }
}
