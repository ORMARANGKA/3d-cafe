<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    private function createUser(string $role = 'admin'): User
    {
        return User::create([
            'name' => ucfirst($role) . ' Test',
            'email' => $role . '@example.test',
            'password' => 'PasswordTest123!',
            'role' => $role,
        ]);
    }

    public function test_login_page_can_be_opened(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Admin Dashboard');
    }

    public function test_admin_can_login_and_access_menu_dashboard(): void
    {
        $user = $this->createUser('admin');

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'PasswordTest123!',
        ])->assertRedirect(route('admin.menus.index'));

        $this->assertAuthenticatedAs($user);

        $this->get(route('admin.menus.index'))
            ->assertOk();
    }

    public function test_staff_cannot_login_to_admin_dashboard(): void
    {
        $user = $this->createUser('staff');

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'PasswordTest123!',
        ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_invalid_credentials_are_rejected(): void
    {
        $this->createUser('admin');

        $this->post('/login', [
            'email' => 'admin@example.test',
            'password' => 'WrongPassword123!',
        ])
            ->assertRedirect()
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_guest_is_redirected_from_admin_dashboard(): void
    {
        $this->get(route('admin.menus.index'))
            ->assertRedirect(route('login'));
    }

    public function test_admin_is_logged_out_and_cannot_reaccess_dashboard(): void
    {
        $user = $this->createUser('admin');

        $this->actingAs($user);

        $this->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();

        $this->get(route('admin.menus.index'))
            ->assertRedirect(route('login'));
    }
}
