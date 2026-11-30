<?php

namespace Tests\Feature\Auth;

use Tests\TestCase;

class PasswordResetPageTest extends TestCase
{
    public function test_guest_can_open_the_password_reset_request_page(): void
    {
        $this->get(route('password.request'))
            ->assertOk()
            ->assertSee('Send Password Reset Link')
            ->assertSee('Masuk');
    }

    public function test_guest_can_open_a_password_reset_link(): void
    {
        $this->get(route('password.reset', ['token' => 'sample-token', 'email' => 'guru@example.test']))
            ->assertOk()
            ->assertSee('name="token"', false)
            ->assertSee('value="sample-token"', false)
            ->assertSee('guru@example.test');
    }
}
