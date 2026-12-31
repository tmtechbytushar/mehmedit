<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AccountTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_customer_can_register_and_sees_their_account(): void
    {
        $this->get('/register')->assertOk();
        $this->post('/register', ['name' => 'Rafi', 'email' => 'rafi@example.com', 'password' => 'correct-horse-9', 'password_confirmation' => 'correct-horse-9'])
            ->assertRedirect('/account');
        $this->get('/account')->assertOk();
        $this->get('/account/profile')->assertOk();
    }

    public function test_weak_passwords_are_refused(): void
    {
        $this->post('/register', ['name' => 'Rafi', 'email' => 'rafi@example.com', 'password' => 'short1', 'password_confirmation' => 'short1'])->assertSessionHasErrors('password');
        $this->assertGuest();
    }

    public function test_login_is_limited_after_five_wrong_passwords(): void
    {
        $user = User::factory()->create();

        foreach (range(1, 5) as $i) {
            $this->post('/login', ['email' => $user->email, 'password' => 'wrong'])->assertSessionHasErrors('email');
        }

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertTooManyRequests();
        $this->assertGuest();
    }

    public function test_password_reset_does_not_reveal_who_has_an_account(): void
    {
        Notification::fake();
        $user = User::factory()->create();

        $known = $this->from('/forgot-password')->post('/forgot-password', ['email' => $user->email]);
        $unknown = $this->from('/forgot-password')->post('/forgot-password', ['email' => 'nobody@example.com']);

        $known->assertRedirect('/forgot-password')->assertSessionHasNoErrors();
        $unknown->assertRedirect('/forgot-password')->assertSessionHasNoErrors();
        Notification::assertSentToTimes($user, ResetPassword::class, 1);
    }

    public function test_changing_email_needs_the_current_password(): void
    {
        $user = User::factory()->create(['email' => 'old@example.com']);
        $this->actingAs($user);

        $this->put('/user/profile-information', ['name' => 'N', 'email' => 'new@example.com'])->assertSessionHasErrorsIn('updateProfileInformation', 'current_password');
        $this->assertSame('old@example.com', $user->fresh()->email);

        $this->put('/user/profile-information', ['name' => 'N', 'email' => 'new@example.com', 'current_password' => 'password'])->assertSessionHasNoErrors();
        $this->assertSame('new@example.com', $user->fresh()->email);
    }

    public function test_guests_are_sent_to_login(): void
    {
        $this->get('/account')->assertRedirect('/login');
        $this->get('/login')->assertOk();
        $this->get('/forgot-password')->assertOk();
    }
}
