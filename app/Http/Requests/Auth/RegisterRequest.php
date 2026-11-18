<?php

namespace App\Http\Requests\Auth;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

// Utils
use Illuminate\Contracts\Validation\Validator;
use App\Helpers\Errors\ValidationErrorHelper;
use App\Rules\StrongPassword;

class RegisterRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'firstName' => ['required', 'string', 'max:255'],
            'lastName' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:users,username'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'mobileNumber' => ['required', 'string', 'max:255', 'unique:users,mobile_number'],
            'password' => ['required', 'string', 'confirmed:passwordConfirmation', new StrongPassword], // Custom confirmation field name passwordConfirmation
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        ValidationErrorHelper::format($validator);
    }
}
