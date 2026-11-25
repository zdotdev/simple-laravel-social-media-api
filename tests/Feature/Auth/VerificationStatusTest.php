<?php

use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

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

    public function test_register_and_verify_user_email_with_already_verified_status(): void
    {
        $user = $this->registerUser();

        $notification = Notification::sent($user, VerifyEmail::class)->first();
        $verificationUrl = $notification->toMail($user)->actionUrl;

        $this->getJson($verificationUrl)
            ->assertOk()
            ->assertExactJson(['message' => 'Email verified successfully']);

        $this->getJson($verificationUrl)
            ->assertStatus(409)
            ->assertExactJson(['message' => 'Status already verified']);
    }

    public function test_register_and_verify_user_email_with_invalid_hash(): void
    {
        $user = $this->registerUser();

        $notification = Notification::sent($user, VerifyEmail::class)->first();
        $verificationUrl = $notification->toMail($user)->actionUrl;

        [, , , $userId, $hash] = explode('/', parse_url($verificationUrl, PHP_URL_PATH));

        $invalidUrl = str_replace($hash, 'invalid', $verificationUrl);

        $this->getJson($invalidUrl)
            ->assertForbidden();

        $this->assertDatabaseHas('verification_status', [
            'user_id' => $user->id,
            'status' => 'pending',
        ]);
    }

    public function test_register_and_verify_user_email_with_invalid_user_id(): void
    {
        $user = $this->registerUser();

        $notification = Notification::sent($user, VerifyEmail::class)->first();
        $verificationUrl = $notification->toMail($user)->actionUrl;

        [, , , $userId, $hash] = explode('/', parse_url($verificationUrl, PHP_URL_PATH));

        $invalidUrl = str_replace($userId, 'invalid', $verificationUrl);

        $this->getJson($invalidUrl)
            ->assertNotFound();

        $this->assertDatabaseHas('verification_status', [
            'user_id' => $user->id,
            'status' => 'pending',
        ]);
    }

    public function test_register_and_verify_user_email_with_expired_token(): void
    {
        $user = $this->registerUser();

        $notification = Notification::sent($user, VerifyEmail::class)->first();
        $verificationUrl = $notification->toMail($user)->actionUrl;

        $this->travel(61)->minutes();

        $this->getJson($verificationUrl)
            ->assertForbidden();

        $this->assertDatabaseHas('verification_status', [
            'user_id' => $user->id,
            'status' => 'pending',
        ]);
        $this->travelBack();
    }

    // TODO:IMPLEMENT RESEND VERIFICATION EMAIL TEST AFTER LOGIN FEATURE
    // public function test_resend_and_verify_user_email(): void
    // {
    //     $user = $this->registerUser();

    //     $this->postJson(route('verification.send'))
    //         ->assertNoContent();

    //     Notification::assertSentTo($user, VerifyEmail::class);

    //     $notification = Notification::sent($user, VerifyEmail::class)->first();
    //     $verificationUrl = $notification->toMail($user)->actionUrl;

    //     $this->getJson($verificationUrl)
    //         ->assertOk()
    //         ->assertExactJson(['message' => 'Email verified successfully']);
    // }
}
