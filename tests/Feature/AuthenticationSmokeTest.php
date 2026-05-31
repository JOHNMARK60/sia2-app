<?php

namespace Tests\Feature;

use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationSmokeTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_authentication_flow_works(): void
    {
        $credentials = [
            'email' => 'student@example.com',
            'password' => 'password',
        ];

        $this->get('/register')->assertOk();

        $this->post('/register', [
            'name' => 'Activity Student',
            'email' => $credentials['email'],
            'password' => $credentials['password'],
            'password_confirmation' => $credentials['password'],
        ])->assertRedirect(RouteServiceProvider::HOME);

        $this->assertAuthenticated();
        $this->get('/dashboard')->assertOk()->assertSee('Dashboard');

        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();
        $this->get('/dashboard')->assertRedirect('/login');

        $this->post('/login', $credentials)->assertRedirect(RouteServiceProvider::HOME);
        $this->assertAuthenticated();
    }
}
