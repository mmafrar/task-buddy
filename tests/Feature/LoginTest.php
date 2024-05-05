<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;
use App\Models\User;

class LoginTest extends TestCase
{
  use RefreshDatabase;

    #[Test]
    public function user_login_with_valid_data()
    {
        $user = User::factory()->create([
            "email"=> "hani@yopmail.com",
            "password"=> bcrypt("password"),
        ]);

        $response = $this->post('/login', [
            'email'=> $user->email,
            'password'=> bcrypt('password'),
        ]);

        $response->assertRedirect('/');
    }

    #[Test]
    public function user_login_with_invalid_email(){
        $response = $this->post('/login',[
            'email'=> 'ana@yopmail.com',//Invalid email
            'password'=> 'password',
        ]);

        $response->assertSessionHasErrors('email');
        $response->assertRedirect('/');
    }

    #[Test]
    public function user_login_with_invalid_password(){
        $response = $this->post('/login',[
            'email'=> 'hani@yopmail.com',
            'password'=> '',
        ]);

        $response->assertSessionHasErrors('password');
        $response->assertRedirect('/');
    }

    #[Test]
    public function user_login_with_empty_data(){
        $response = $this->post('/login',[
            'email'=> '',
            'password'=> '',
        ]);

        $response->assertSessionHasErrors('email','password');
        $response->assertRedirect('/');
    }


}
