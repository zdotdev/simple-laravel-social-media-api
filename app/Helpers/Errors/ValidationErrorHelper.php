<?php

namespace App\Helpers\Errors;

// Utils
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Symfony\Component\HttpFoundation\Response;

class ValidationErrorHelper
{
    public static function format(Validator $validator): void
    {
        throw new HttpResponseException(
            response()->json([
                'success' => false,
                'error_code' => 'VALIDATION_ERROR',
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], Response::HTTP_CONFLICT)
        );
    }
}
