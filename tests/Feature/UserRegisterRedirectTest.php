<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserRegisterRedirectTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_register_saves_data_and_redirects_to_login(): void
    {
        $response = $this->post(route('register.submit'), [
            'name' => 'Demo User',
            'username' => 'demo-user',
            'email' => 'demo@example.com',
            'password' => 'secret123',
            'address' => 'Kabupaten Bogor - Cibinong',
        ]);

        $response->assertRedirect(route('login.user'));

        $this->assertDatabaseHas('users', [
            'name' => 'Demo User',
            'username' => 'demo-user',
            'email' => 'demo@example.com',
            'address' => 'Kabupaten Bogor - Cibinong',
            'role' => 'user',
        ]);

        $this->assertTrue(User::where('email', 'demo@example.com')->exists());
    }
}
