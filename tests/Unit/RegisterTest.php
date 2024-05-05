<?php

namespace Tests\Unit;

use App\Http\Controllers\Auth\RegisterController;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class RegisterTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test user registration with valid data.
     *
     * @return void
     */
    public function test_register_with_valid_data()
    {
        $controller = new RegisterController();

        $name = 'Asma Hanifah';
        $email = 'hani@yopmail.com';
        $password = 'password123';

        //Act
        $request = new Request([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'password_confirmation' => $password,
        ]);
        
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        //Assert
        $this->assertTrue($validator->passes());

        $user = $controller->register($request);

        $this->assertDatabaseHas('users', [
            'name' => $name,
            'email' => $email,
        ]);
    }

    /**
     * Test user registration with invalid data.
     *
     * @return void
     */
    public function test_register_with_invalid_data()
    {
        $controller = new RegisterController();

        $request = new Request([
            // Invalid data with empty
        ]);

        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $this->assertFalse($validator->passes());
    }
}
