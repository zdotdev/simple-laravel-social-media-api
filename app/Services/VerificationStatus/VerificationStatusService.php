<?php

namespace App\Services\VerificationStatus;

// Interfaces
use App\Services\VerificationStatus\Interfaces\VerificationStatusServiceInterface;
use App\Services\Users\Interfaces\UserServiceInterface;

// Services
use App\Services\Abstracts\AbstractService;

// Repositories
use App\Repositories\VerificationStatus\Interfaces\VerificationStatusRepositoryInterface;

// Models
use App\Models\Interfaces\VerificationStatusInterface;

// Utils
use Exception;
use App\Exceptions\EmailAlreadyVerified;
use App\Exceptions\UserNotFound;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;

class VerificationStatusService extends AbstractService implements VerificationStatusServiceInterface
{
    private UserServiceInterface $userService;
    private VerificationStatusRepositoryInterface $verificationStatusRepository;

    public function __construct(UserServiceInterface $userService, VerificationStatusRepositoryInterface $verificationStatusRepository)
    {
        parent::__construct($verificationStatusRepository);
        $this->userService = $userService;
    }

    /**
     * Verifies the status of a given entity by its ID.
     * @param string $id The ID of the entity to verify.
     * @param string $hash The hash to verify against the user's email.
     */
    public function verifyStatus(string $id, string $hash): bool
    {
        $user = $this->userService->findByUuid($id);

        if (!$user) {
            throw new UserNotFound('User not found');
        }

        if (!hash_equals(sha1($user->getEmailForVerification()), $hash)) {
            throw new ConflictHttpException('Invalid verification hash');
        }

        $verificationStatus = $this->findOneBy(['user_id' => $id]);

        if (!$verificationStatus) {
            throw new ConflictHttpException('Can\'t verify status');
        }

        if ($verificationStatus->status === 'verified') {
            throw new EmailAlreadyVerified('Status already verified');
        }

        $this->update($verificationStatus->id, ['status' => 'verified', 'remarks' => 'Verified successfully']);

        return true;
    }

    /**
     * Checks the verification status of a given entity by its ID.
     * @param string $id The ID of the entity to check.
     */
    public function getUserVerificationStatus(string $id): VerificationStatusInterface
    {
        $verificationStatus = $this->findOneBy(['user_id' => $id]);

        if (!$verificationStatus) {
            throw new ConflictHttpException('Can\'t check status');
        }

        return $verificationStatus;
    }
}
