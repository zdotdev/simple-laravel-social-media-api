<?php

namespace App\Models\Interfaces;

use App\Models\Interfaces\ModelInterface;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\VerificationStatus;
use Tymon\JWTAuth\Contracts\JWTSubject;

/**
 * @property string $id
 * @property string $first_name
 * @property string $last_name
 * @property string $username
 * @property string $email
 * @property string $password
 * @property string $mobile_number
 * @property string $refresh_token
 * @property VerificationStatus $verificationStatus
 */
interface UserInterface extends ModelInterface, MustVerifyEmail, JWTSubject
{
    //
}
