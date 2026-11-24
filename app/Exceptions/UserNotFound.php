<?php

namespace App\Exceptions;

use RuntimeException;

// Utils
use App\Helpers\Logs\ConsoleLogHelper;

class UserNotFound extends RuntimeException
{
    /**
     * Report the exception.
     */
    public function report(): void
    {
        ConsoleLogHelper::consoleLog(__METHOD__, $this->getMessage());
    }
}
