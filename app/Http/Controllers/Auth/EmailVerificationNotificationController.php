<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

// Services
use App\Services\VerificationStatus\Interfaces\VerificationStatusServiceInterface;

class EmailVerificationNotificationController extends Controller
{
    /**
     * Send a new email verification notification.
     */
    private VerificationStatusServiceInterface $verificationStatusService;

    public function __construct(VerificationStatusServiceInterface $verificationStatusService)
    {
        $this->verificationStatusService = $verificationStatusService;
    }

    public function store(Request $request): JsonResponse
    {
        $getUserVerificationStatus = $this->verificationStatusService->findOneBy(['user_id' => $request->user()->id]);

        if ($getUserVerificationStatus->status === 'verified') {
            return response()->json(['status' => 'already-verified']);
        }

        $request->user()->sendEmailVerificationNotification();

        return response()->json(['status' => 'verification-link-sent']);
    }
}
