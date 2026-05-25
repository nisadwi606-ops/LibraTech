<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserLoginRedirectTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_login_form_redirects_to_dashboard_user(): void
    {
        User::create([
            'name' => 'Demo User',
            'username' => 'demo-user',
            'email' => 'demo@example.com',
            'password' => 'secret123',
            'address' => 'Kabupaten Bogor - Cibinong',
            'role' => 'user',
            'is_active' => true,
        ]);

        $response = $this->post(route('login.user.submit'), [
            'username' => 'demo-user',
            'email' => 'demo@example.com',
            'password' => 'secret123',
        ]);

        $response->assertRedirect(route('dashboarduser'));
        $response->assertSessionHas('logged_in_user');
    }
}
