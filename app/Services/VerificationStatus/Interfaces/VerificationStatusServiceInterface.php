<?php

namespace App\Services\VerificationStatus\Interfaces;

// Interfaces
use App\Services\Abstracts\Interfaces\AbstractServiceInterface;

// Models
use App\Models\Interfaces\VerificationStatusInterface;

interface VerificationStatusServiceInterface extends AbstractServiceInterface
{
    /**
     * Verifies the status of a given entity by its ID.
     * @param string $id The ID of the entity to verify.
     * @param string $hash The hash to verify against the user's email.
     * @return bool True if the status is successfully verified, false otherwise.
     */
    public function verifyStatus(string $id, string $hash): bool;

    /**
     * Checks the verification status of a given entity by its ID.
     * @param string $id The ID of the entity to check.
     * @return VerificationStatusInterface The verification status of the entity.
     */
    public function getUserVerificationStatus(string $id): VerificationStatusInterface;
}
