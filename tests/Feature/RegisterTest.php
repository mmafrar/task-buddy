<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

class RegisterTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function user_can_register_with_valid_data()
    {
        $userData = [
            'name' => 'Lala',
            'email' => 'lala@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ];

        $response = $this->post('/register', $userData);

        $response->assertRedirect('/dashboard');
        $this->assertDatabaseHas('users', [
            'name' => 'Lala',
            'email' => 'lala@example.com',
        ]);
    }

    #[Test]
    public function user_cannot_register_with_invalid_email()
    {
        $userData = [
            'name'=> 'Lala',
            'email' => 'invalidemail', // Invalid email
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ];

        $response = $this->post('/register', $userData);

        $response->assertSessionHasErrors(['email']);
        $this->assertDatabaseMissing('users', [
            'email' => 'invalidemail',
        ]);
    }

    #[Test]
    public function user_cannot_register_with_invalid_password()
    {
        $userData = [
            'name'=> 'Lala',
            'email' => 'lala@example.com',
            'password' => 'passwo', //Invalid password
            'password_confirmation' => 'password123',
        ];

        $response = $this->post('/register', $userData);

        $response->assertSessionHasErrors(['password']);
        $this->assertDatabaseMissing('users', [
            'password' => 'short',
        ]);
    }

    #[Test]
    public function user_cannot_register_with_invalid_password_confirmation()
    {
        // Act: Simulate password confirmation request without authentication
        $response = $this->post('/password/confirm', [
            'password' => 'password', // Example password for confirmation
        ]);

        // Assert: Check if redirected to login
        $response->assertRedirect('/login');
    }

    #[Test]
    public function user_cannot_register_with_empty_data()
    {
        $userData = [
            // Empty Data
        ];

        $response = $this->post('/register', $userData);

        $response->assertSessionHasErrors([
            'name', 'email', 'password',
        ]);
        $this->assertDatabaseMissing('users', [
            'email' => 'invalidemail',
        ]);
    }   

    #[Test]
    public function user_cannot_register_with_empty_fullname()
    {
        $userData = [
            //empty name
            'email' => 'lala@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ];

        $response = $this->post('/register', $userData);

        $response->assertSessionHasErrors(['name']);
        $this->assertDatabaseMissing('users', [
            'name' => 'lala',
        ]);
    }

}