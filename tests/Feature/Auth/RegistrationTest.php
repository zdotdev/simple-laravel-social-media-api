<?php

use Tests\TestCase;
use App\Models\User;
use Illuminate\Testing\TestResponse;

class RegistrationTest extends TestCase
{
    /**
     * TODO: Add more registration test cases for edge scenarios:
     * - Expected Response for missing fields
     * - Expected Response for invalid email format
     * - Expected Response for weak password
     * - Expected Response for password confirmation mismatch
     * - Expected Response for existing email
     * - Expected Response for existing username
     * - Expected Response for existing mobile number
     * - Expected Response for missing password confirmation
     * - Expected Response for missing first name
     * - Expected Response for missing last name
     * - Expected Response for missing username
     * - Expected Response for missing email
     * - Expected Response for missing mobile number
     * - Expected Response for missing all fields
     * - Expected Response for missing password
     * - Check User Exists After Successful Registration
     */

    /**
     * Sample of password used for registration tests
     * @var string
     */
    protected static string $password = 'VeryStrongPassword77364$*';

    private function registerUser(
        ?string $password = null,
        ?string $email = null,
        ?string $username = null,
        ?string $mobileNumber = null,
        ?string $passwordConfirmation = null,
        ?string $firstName = null,
        ?string $lastName = null,
    ): User|TestResponse
    {
        $email = $email ?? fake()->unique()->safeEmail();

        $response = $this->postJson(route('register'), [
            'firstName' => $firstName ?? fake()->firstName(),
            'lastName' => $lastName ?? fake()->lastName(),
            'username' => $username ?? fake()->userName(),
            'email' => $email,
            'password' => $password ?? static::$password,
            'passwordConfirmation' => $passwordConfirmation ?? $password ?? static::$password,
            'mobileNumber' => $mobileNumber ?? fake()->phoneNumber(),
        ]);

        if ($response->status() === 204) {
            $response->assertNoContent();
            return User::where('email', $email)->firstOrFail();
        }

        return $response;
    }

    public function test_register_user(): void
    {
        $response = $this->postJson(route('register'), [
            'firstName' => fake()->firstName(),
            'lastName' => fake()->lastName(),
            'username' => fake()->userName(),
            'email' => fake()->unique()->safeEmail(),
            'password' => static::$password,
            'passwordConfirmation' => static::$password,
            'mobileNumber' => fake()->phoneNumber(),
        ]);

        $response->assertStatus(204);
    }

    public function test_multiple_registration_under_one_minute(): void
    {
        $userOne = $this->registerUser();

        $userTwo = $this->registerUser();

        $this->assertInstanceOf(User::class, $userOne);

        $userTwo->assertStatus(429);
    }

    public function test_register_user_with_weak_password(): void
    {
        $response = $this->registerUser('password');

        $response->assertStatus(409);
    }

    public function test_register_user_with_existing_email(): void
    {
        $userOne = $this->registerUser();

        $this->travel(5)->minutes();

        $userTwo = $this->registerUser(email: $userOne->email);

        $userTwo->assertStatus(409);

        $this->travelBack();
    }

    public function test_register_user_with_invalid_email(): void
    {
        $response = $this->registerUser(email: 'invalid-email');

        $response->assertStatus(409);
    }

    public function test_register_user_with_existing_username(): void
    {
        $userOne = $this->registerUser();

        $this->travel(5)->minutes();

        $response = $this->registerUser(username: $userOne->username);

        $this->travelBack();

        $response->assertStatus(409);
    }

    public function test_register_user_with_existing_mobile_number(): void
    {
        $userOne = $this->registerUser();

        $this->travel(5)->minutes();

        $response = $this->registerUser(mobileNumber: $userOne->mobile_number);

        $this->travelBack();

        $response->assertStatus(409);
    }

    public function test_register_user_with_existing_password_confirmation_mismatch(): void
    {
        $response = $this->registerUser(passwordConfirmation: 'different_password');

        $response->assertStatus(409);
    }

    public function test_register_user_with_missing_password_confirmation(): void
    {
        $response = $this->registerUser(passwordConfirmation: '');

        $response->assertStatus(409);
    }

    public function test_register_user_with_missing_first_name(): void
    {
        $response = $this->registerUser(firstName: '');

        $response->assertStatus(409);
    }

    public function test_register_user_with_missing_last_name(): void
    {
        $response = $this->registerUser(lastName: '');

        $response->assertStatus(409);
    }

    public function test_register_user_with_missing_username(): void
    {
        $response = $this->registerUser(username: '');

        $response->assertStatus(409);
    }

    public function test_register_user_with_missing_email(): void
    {
        $response = $this->registerUser(email: '');

        $response->assertStatus(409);
    }

    public function test_register_user_with_missing_mobile_number(): void
    {
        $response = $this->registerUser(mobileNumber: '');

        $response->assertStatus(409);
    }

    public function test_register_user_with_missing_password(): void
    {
        $response = $this->registerUser(password: '');

        $response->assertStatus(409);
    }
}
