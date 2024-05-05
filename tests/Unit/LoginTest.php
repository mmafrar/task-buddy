<?php

namespace Tests\Unit;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test validating a password.
     */
    public function test_validate_password()
    {
        // Create a user with a password
        $password = 'password';
        $user = User::factory()->create([
            'password' => Hash::make($password),
        ]);

        // Test a valid password
        $isValidPassword = Hash::check($password, $user->password);
        $this->assertTrue($isValidPassword);
    }

    /**
     * Test validating an invalid password.
     */
    public function test_validate_invalid_password()
    {
        // Create a user with a password
        $password = 'password123';
        $user = User::factory()->create([
            'password' => Hash::make($password),
        ]);

        // Test an invalid password
        $isInvalidPassword = Hash::check('invalid_password', $user->password);
        $this->assertFalse($isInvalidPassword);
    }
}
