<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that an existing user can log in successfully.
     */
    public function test_login_existing_user_succeeds(): void
    {
        $user = User::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => Hash::make('password123'),
        ]);

        $response = $this->post('/login', [
            'email' => 'john@example.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect('/');
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test that an existing user login fails with incorrect password.
     */
    public function test_login_existing_user_incorrect_password_fails(): void
    {
        User::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => Hash::make('password123'),
        ]);

        $response = $this->post('/login', [
            'email' => 'john@example.com',
            'password' => 'wrongpassword',
        ]);

        $response->assertSessionHasErrors(['password']);
        $this->assertGuest();
    }

    /**
     * Test that a non-existent user automatically registers and logs in on login request.
     */
    public function test_login_new_user_automatically_registers_and_logins(): void
    {
        $response = $this->post('/login', [
            'email' => 'newuser@example.com',
            'password' => 'securepassword123',
        ]);

        $response->assertRedirect('/');

        // Check user is registered and logged in
        $this->assertDatabaseHas('users', [
            'email' => 'newuser@example.com',
            'name' => 'Newuser',
        ]);

        $user = User::where('email', 'newuser@example.com')->first();
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test that a non-existent user login fails if password doesn't meet minimum requirements.
     */
    public function test_login_new_user_short_password_fails_validation(): void
    {
        $response = $this->post('/login', [
            'email' => 'shortpwd@example.com',
            'password' => 'short', // 5 chars
        ]);

        $response->assertSessionHasErrors(['password']);
        $this->assertGuest();
    }
}
