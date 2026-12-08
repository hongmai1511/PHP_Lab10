<?php

namespace Tests\Feature;

use App\Models\Admin;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_the_admin_login(): void
    {
        $this->get('/dashboard')->assertRedirect(route('admin.login'));
        $this->get('/admin')->assertOk()->assertSee('Đăng nhập quản trị');
    }

    public function test_admin_login_rejects_invalid_credentials_and_accepts_valid_credentials(): void
    {
        $email = 'admin@example.test';
        $password = 'local-test-password';
        $admin = new Admin;
        $admin->forceFill([
            'admin_email' => $email,
            'admin_password' => Hash::make($password),
            'admin_name' => 'Quản trị viên',
            'admin_phone' => '0900000000',
        ])->save();

        $this->from('/admin')
            ->post('/admin-dashboard', ['admin_email' => $email, 'password' => 'wrong-password'])
            ->assertRedirect('/admin')
            ->assertSessionHasErrors('admin_email');
        $this->assertGuest('admin');

        $this->post('/admin-dashboard', ['admin_email' => $email, 'password' => $password])
            ->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($admin, 'admin');
        $this->get('/dashboard')->assertOk()->assertSee('Quản trị viên');

        $this->post('/logout')->assertRedirect('/admin');
        $this->assertGuest('admin');
        $this->get('/dashboard')->assertRedirect(route('admin.login'));
    }
}
