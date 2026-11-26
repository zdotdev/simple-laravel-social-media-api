<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

// Models
use App\Models\User;

// Services
use App\Services\VerificationStatus\Interfaces\VerificationStatusServiceInterface;

class EnsureEmailIsVerified
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    private VerificationStatusServiceInterface $verificationStatusService;

    public function __construct(VerificationStatusServiceInterface $verificationStatusService)
    {
        $this->verificationStatusService = $verificationStatusService;
    }

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!($user instanceof User)) {
            return response()->json(['message' => 'Failed to validate user.'], 401);
        }

        $getUserVerificationStatus = $this->verificationStatusService->getUserVerificationStatus($user->id);

        if ($getUserVerificationStatus->status !== 'verified') {
            return response()->json(['message' => 'Your email address is not verified.'], 409);
        }

        return $next($request);
    }
}
