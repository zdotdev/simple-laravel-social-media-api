<?php

namespace App\Helpers\Logs;

// Utils
use Illuminate\Support\Facades\Log;

class ConsoleLogHelper
{
    public static function consoleLog(string $origin, string $message): void
    {
        Log::channel('console')->info('[' . $origin . '] ' . $message);
    }
}
