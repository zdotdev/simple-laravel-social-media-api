<?php

namespace App\Services\VerificationStatus\Interfaces;

// Interfaces
use App\Services\Abstracts\Interfaces\AbstractServiceInterface;

interface VerificationStatusServiceInterface extends AbstractServiceInterface
{
    /**
     * Verifies the status of a given entity by its ID.
     * @param string $id The ID of the entity to verify.
     * @param string $hash The hash to verify against the user's email.
     */
    public function verifyStatus(string $id, string $hash): bool;

    /**
     * Checks the verification status of a given entity by its ID.
     * @param string $id The ID of the entity to check.
     */
    public function checkVerificationStatus(string $id): string;
}
