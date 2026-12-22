<?php

namespace Tests\Feature;

use App\Models\Menu;
use App\Models\MenuCategory;
use App\Models\MenuVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_dashboard_statistics_and_quick_actions(): void
    {
        $admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin-dashboard@example.test',
            'password' => 'PasswordTest123!',
            'role' => 'admin',
        ]);
        $category = MenuCategory::create(['name' => 'Coffee']);
        $available = Menu::create([
            'category_id' => $category->id,
            'name' => 'Latte',
            'description' => 'Latte',
            'price' => 25000,
            'is_available' => true,
        ]);
        Menu::create([
            'category_id' => $category->id,
            'name' => 'Unavailable',
            'description' => 'Unavailable',
            'price' => 20000,
            'is_available' => false,
        ]);
        MenuVariant::create([
            'menu_id' => $available->id,
            'name' => 'Large',
            'price' => 30000,
            'is_available' => true,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Total Menu')
            ->assertSee('Total Kategori')
            ->assertSee('Total Varian Menu')
            ->assertSee('Menu Tersedia')
            ->assertSee('Kelola Menu')
            ->assertSee('Kelola Kategori');
    }
}
