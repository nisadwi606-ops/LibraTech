<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminLoginRedirectTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_admin_requires_admin_session(): void
    {
        $response = $this->get(route('dashboardadmin'));

        $response->assertRedirect(route('login.admin'));
    }

    public function test_admin_login_redirects_to_dashboard_admin(): void
    {
        User::create([
            'name' => 'Admin LibraTech',
            'username' => 'admin',
            'email' => 'admin@libratech.test',
            'password' => 'password',
            'address' => 'Kantor Admin LibraTech',
            'role' => 'admin',
            'is_active' => true,
        ]);

        $response = $this->post(route('login.admin.submit'), [
            'username' => 'admin',
            'email' => 'admin@libratech.test',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('dashboardadmin'));
        $response->assertSessionHas('logged_in_admin');
    }
}
