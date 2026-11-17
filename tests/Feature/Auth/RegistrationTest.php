<?php

use Tests\TestCase;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RegistrationTest extends testCase
{
    protected static ?string $password;

    public function test_register_user(): void
    {
        $response = $this->postJson('register', [
            'firstName' => fake()->firstName(),
            'lastName' => fake()->lastName(),
            'username' => fake()->userName(),
            'email' => fake()->unique()->safeEmail(),
            'password' => static::$password ??= Hash::make('password'),
            'passwordConfirmation' => static::$password ??= Hash::make('password'),
            'mobileNumber' => fake()->phoneNumber(),
        ]);

        $response->assertStatus(204);
    }
}
