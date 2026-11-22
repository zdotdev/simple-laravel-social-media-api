<?php

namespace App\Models\Interfaces;

use App\Models\Interfaces\ModelInterface;

use Illuminate\Contracts\Auth\MustVerifyEmail;

interface UserInterface extends ModelInterface, MustVerifyEmail
{
    //
}
