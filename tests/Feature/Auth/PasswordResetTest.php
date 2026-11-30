<?php

namespace Tests\Feature\Auth;

use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    public function test_forgot_password_page_is_not_available_for_campus_accounts(): void
    {
        $this->get('/forgot-password')->assertNotFound();
    }

    public function test_forgot_password_submission_is_not_available_for_campus_accounts(): void
    {
        $this->post('/forgot-password')->assertNotFound();
    }

    public function test_reset_password_page_is_not_available_for_campus_accounts(): void
    {
        $this->get('/reset-password/invalid-token')->assertNotFound();
    }

    public function test_reset_password_submission_is_not_available_for_campus_accounts(): void
    {
        $this->post('/reset-password')->assertNotFound();
    }
}
