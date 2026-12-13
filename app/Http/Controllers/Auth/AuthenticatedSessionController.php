<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Tymon\JWTAuth\JWTAuth;

// Services
use App\Services\Users\Interfaces\UserServiceInterface;
use Illuminate\Support\Facades\Log;

class AuthenticatedSessionController extends Controller
{

    // protected UserServiceInterface $userService;
    public function __construct(
        private readonly UserServiceInterface $userService,
        private readonly JWTAuth $jwt,
        )
    {
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): Response
    {
        $emailOrUsername = $request->input('email');
        $password = $request->input('password');

        $user = $this->userService->validateUserCredentials($emailOrUsername, $password);

        $token = $this->jwt->fromUser($user);

        // $request->session()->regenerate();

        return response()->noContent()->withCookie(cookie(
            name: 'access_token',
            value: $token,
            minutes: config('jwt.ttl'),
            path: '/',
            secure: true,
            httpOnly: true,
            sameSite: 'lax',
        ));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): Response
    {
        // This must run first cuz JWT guard clears the authenticated user during logout, so $request->user() afterward may be null.
        Log::debug($request->user()->getAuthIdentifier());

        Auth::guard('web')->logout();

        // $request->session()->invalidate();

        // $request->session()->regenerateToken();

        return response()->noContent()->withCookie(cookie()->forget('access_token', '/'));;
    }
}
