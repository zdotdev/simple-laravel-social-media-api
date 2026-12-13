<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

// Services
use App\Services\VerificationStatus\Interfaces\VerificationStatusServiceInterface;

class VerifyEmailController extends Controller
{
    public function __construct(private readonly VerificationStatusServiceInterface $verificationStatusService)
    {
    }

    /**
     * Mark the authenticated user's email address as verified.
     * @param string $id The ID of the user to verify.
     * @param string $hash The verification hash.
     * @return JsonResponse
     */
    public function __invoke(string $id, string $hash): JsonResponse
    {
        $this->verificationStatusService->verifyStatus($id, $hash);

        return response()->json(['message' => 'Email verified successfully'], 200);
    }
}
