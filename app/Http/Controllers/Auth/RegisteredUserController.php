<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use App\Http\Requests\Auth\RegisterRequest;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

// Services
use App\Services\Users\Interfaces\UserServiceInterface;

class RegisteredUserController extends Controller
{

    public function __construct(private readonly UserServiceInterface $userServiceInterface)
    {
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(RegisterRequest $request): Response
    {
        $this->userServiceInterface->create([
            'firstName' => $request->firstName,
            'lastName' => $request->lastName,
            'username' => $request->username,
            'email' => $request->email,
            'mobileNumber' => $request->mobileNumber,
            'password' => Hash::make($request->password),
        ]);

        // event(new Registered($user));

        return response()->noContent();
    }
}
