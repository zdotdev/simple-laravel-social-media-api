<?php

use Tests\TestCase;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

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

    public function test_register_user(): void
    {
        $response = $this->postJson(route('register'), [
            'firstName' => fake()->firstName(),
            'lastName' => fake()->lastName(),
            'username' => fake()->userName(),
            'email' => fake()->unique()->safeEmail(),
            'password' => 'VeryStrongPassword77364$*',
            'passwordConfirmation' => 'VeryStrongPassword77364$*',
            'mobileNumber' => fake()->phoneNumber(),
        ]);

        $response->assertStatus(204);
    }

    public function test_register_user_with_weak_password(): void
    {
        $response = $this->postJson(route('register'), [
            'firstName' => fake()->firstName(),
            'lastName' => fake()->lastName(),
            'username' => fake()->userName(),
            'email' => fake()->unique()->safeEmail(),
            'password' => 'password',
            'passwordConfirmation' => 'password',
            'mobileNumber' => fake()->phoneNumber(),
        ]);

        $response->assertStatus(409);
    }

    public function test_register_user_with_existing_email(): void
    {
        $userOne = User::factory()->create();

        $userTwo = $this->postJson(route('register'), [
            'firstName' => fake()->firstName(),
            'lastName' => fake()->lastName(),
            'username' => fake()->userName(),
            'email' => $userOne->email,
            'password' => static::$password,
            'passwordConfirmation' => static::$password,
            'mobileNumber' => fake()->phoneNumber(),
        ]);

        $userTwo->assertStatus(409);
    }

    public function test_register_user_with_existing_username(): void
    {
        $userOne = User::factory()->create();

        $response = $this->postJson(route('register'), [
            'firstName' => fake()->firstName(),
            'lastName' => fake()->lastName(),
            'username' => $userOne->username,
            'email' => fake()->unique()->safeEmail(),
            'password' => static::$password,
            'passwordConfirmation' => static::$password,
            'mobileNumber' => fake()->phoneNumber(),
        ]);

        $response->assertStatus(409);
    }

    public function test_register_user_with_existing_mobile_number(): void
    {
        $userOne = User::factory()->create();

        $response = $this->postJson(route('register'), [
            'firstName' => fake()->firstName(),
            'lastName' => fake()->lastName(),
            'username' => fake()->userName(),
            'email' => fake()->unique()->safeEmail(),
            'mobileNumber' => $userOne->mobile_number,
            'password' => static::$password,
            'passwordConfirmation' => static::$password,
        ]);

        $response->assertStatus(409);
    }

    public function test_register_user_with_existing_password_confirmation_mismatch(): void
    {
        $response = $this->postJson(route('register'), [
            'firstName' => fake()->firstName(),
            'lastName' => fake()->lastName(),
            'username' => fake()->userName(),
            'email' => fake()->unique()->safeEmail(),
            'mobileNumber' => fake()->phoneNumber(),
            'password' => static::$password,
            'passwordConfirmation' => 'different_password',
        ]);

        $response->assertStatus(409);
    }

    public function test_register_user_with_missing_password_confirmation(): void
    {
        $response = $this->postJson(route('register'), [
            'firstName' => fake()->firstName(),
            'lastName' => fake()->lastName(),
            'username' => fake()->userName(),
            'email' => fake()->unique()->safeEmail(),
            'mobileNumber' => fake()->phoneNumber(),
            'password' => static::$password,
        ]);

        $response->assertStatus(409);
    }

    public function test_register_user_with_missing_first_name(): void
    {
        $response = $this->postJson(route('register'), [
            'lastName' => fake()->lastName(),
            'username' => fake()->userName(),
            'email' => fake()->unique()->safeEmail(),
            'mobileNumber' => fake()->phoneNumber(),
            'password' => static::$password,
            'passwordConfirmation' => static::$password,
        ]);

        $response->assertStatus(409);
    }

    public function test_register_user_with_missing_last_name(): void
    {
        $response = $this->postJson(route('register'), [
            'firstName' => fake()->firstName(),
            'username' => fake()->userName(),
            'email' => fake()->unique()->safeEmail(),
            'mobileNumber' => fake()->phoneNumber(),
            'password' => static::$password,
            'passwordConfirmation' => static::$password,
        ]);

        $response->assertStatus(409);
    }

    public function test_register_user_with_missing_username(): void
    {
        $response = $this->postJson(route('register'), [
            'lastName' => fake()->lastName(),
            'firstName' => fake()->firstName(),
            'email' => fake()->unique()->safeEmail(),
            'mobileNumber' => fake()->phoneNumber(),
            'password' => static::$password,
            'passwordConfirmation' => static::$password,
        ]);

        $response->assertStatus(409);
    }

    public function test_register_user_with_missing_email(): void
    {
        $response = $this->postJson(route('register'), [
            'lastName' => fake()->lastName(),
            'firstName' => fake()->firstName(),
            'username' => fake()->userName(),
            'mobileNumber' => fake()->phoneNumber(),
            'password' => static::$password,
            'passwordConfirmation' => static::$password,
        ]);

        $response->assertStatus(409);
    }

    public function test_register_user_with_missing_mobile_number(): void
    {
        $response = $this->postJson(route('register'), [
            'lastName' => fake()->lastName(),
            'firstName' => fake()->firstName(),
            'username' => fake()->userName(),
            'email' => fake()->unique()->safeEmail(),
            'password' => static::$password,
            'passwordConfirmation' => static::$password,
        ]);

        $response->assertStatus(409);
    }

    public function test_register_user_with_missing_password(): void
    {
        $response = $this->postJson(route('register'), [
            'lastName' => fake()->lastName(),
            'firstName' => fake()->firstName(),
            'username' => fake()->userName(),
            'email' => fake()->unique()->safeEmail(),
            'mobileNumber' => fake()->phoneNumber(),
            'passwordConfirmation' => static::$password,
        ]);

        $response->assertStatus(409);
    }
}
