<?php

use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

use Tests\Feature\Auth\RegistrationTest;

class VerificationStatusTest extends TestCase
{
    protected static string $password = 'VeryStrongPassword77364$*';

    private function registerUser(): User
    {
        Notification::fake();

        $email = fake()->unique()->safeEmail();

        $response = $this->postJson(route('register'), [
            'firstName' => fake()->firstName(),
            'lastName' => fake()->lastName(),
            'username' => fake()->userName(),
            'email' => $email,
            'password' => static::$password,
            'passwordConfirmation' => static::$password,
            'mobileNumber' => fake()->phoneNumber(),
        ]);

        $response->assertNoContent();

        $user = User::where('email', $email)->firstOrFail();

        $this->assertDatabaseHas('verification_status', [
            'user_id' => $user->id,
            'status' => 'pending',
        ]);

        Notification::assertSentTo($user, VerifyEmail::class);

        return $user;
    }

    public function test_register_and_verify_user_email(): void
    {
        $user = $this->registerUser();

        $notification = Notification::sent($user, VerifyEmail::class)->first();
        $verificationUrl = $notification->toMail($user)->actionUrl;

        $this->getJson($verificationUrl)
            ->assertOk()
            ->assertExactJson(['message' => 'Email verified successfully']);

        $this->assertDatabaseHas('verification_status', [
            'user_id' => $user->id,
            'status' => 'verified',
            'remarks' => 'Verified successfully',
        ]);
    }

    public function test_register_and_verify_user_email_with_invalid_token(): void
    {
        $user = $this->registerUser();

        $notification = Notification::sent($user, VerifyEmail::class)->first();
        $verificationUrl = $notification->toMail($user)->actionUrl;

        $invalidUrl = preg_replace('/signature=[^&]+/', 'signature=invalid', $verificationUrl);

        $this->getJson($invalidUrl)
            ->assertForbidden();

        $this->assertDatabaseHas('verification_status', [
            'user_id' => $user->id,
            'status' => 'pending',
        ]);
    }
}
