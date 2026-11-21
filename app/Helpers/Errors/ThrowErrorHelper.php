<?php

namespace App\Helpers\Errors;

// Utils
use App\helpers\Logs\ConsoleLogHelper;

class ThrowErrorHelper
{
    public static function throwError(string $message): never
    {
        throw new \Exception($message);
    }

    public static function throwErrorWithLogs(string $origin, string $message): never
    {
        ConsoleLogHelper::consoleLog($origin, $message);
        self::throwError($message);
    }
}
