<?php

namespace Tests\Feature;

use App\Models\Menu;
use App\Models\MenuCategory;
use App\Models\MenuVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AllMenuTest extends TestCase
{
    use RefreshDatabase;

    private function createUser(string $role): User
    {
        return User::create([
            'name' => ucfirst($role) . ' Test',
            'email' => $role . '@all-menu.test',
            'password' => 'PasswordTest123!',
            'role' => $role,
        ]);
    }

    public function test_admin_can_open_all_menus_page(): void
    {
        $admin = $this->createUser('admin');

        $this->actingAs($admin)
            ->get(route('admin.all-menus.index'))
            ->assertOk()
            ->assertSee('SEMUA MENU')
            ->assertSee('Daftar seluruh menu 3D Cafe.');
    }

    public function test_guest_cannot_open_all_menus_page(): void
    {
        $this->get(route('admin.all-menus.index'))
            ->assertRedirect(route('login'));
    }

    public function test_staff_cannot_open_all_menus_page(): void
    {
        $staff = $this->createUser('staff');

        $this->actingAs($staff)
            ->get(route('admin.all-menus.index'))
            ->assertForbidden();
    }

    public function test_all_menus_are_displayed(): void
    {
        $category = MenuCategory::create(['name' => 'Coffee']);
        Menu::create([
            'category_id' => $category->id,
            'name' => 'Vanilla Latte',
            'description' => 'Latte dengan vanilla',
            'price' => 28000,
            'is_available' => true,
        ]);
        Menu::create([
            'category_id' => $category->id,
            'name' => 'Americano',
            'description' => 'Kopi hitam',
            'price' => 22000,
            'is_available' => true,
        ]);

        $this->actingAs($this->createUser('admin'))
            ->get(route('admin.all-menus.index'))
            ->assertOk()
            ->assertSee('Vanilla Latte')
            ->assertSee('Americano')
            ->assertSee('Total: 2 menu');
    }

    public function test_menus_are_grouped_by_dynamic_database_categories(): void
    {
        $coffee = MenuCategory::create(['name' => 'Coffee']);
        $tea = MenuCategory::create(['name' => 'Tea']);
        MenuCategory::create(['name' => 'Empty Category']);

        Menu::create([
            'category_id' => $coffee->id,
            'name' => 'Vanilla Latte',
            'description' => 'Latte',
            'price' => 28000,
            'is_available' => true,
        ]);
        Menu::create([
            'category_id' => $tea->id,
            'name' => 'Green Tea',
            'description' => 'Tea',
            'price' => 18000,
            'is_available' => true,
        ]);

        $this->actingAs($this->createUser('admin'))
            ->get(route('admin.all-menus.index'))
            ->assertOk()
            ->assertSee('Coffee')
            ->assertSee('Tea')
            ->assertSee('Empty Category')
            ->assertSee('Belum ada menu')
            ->assertSee('Vanilla Latte')
            ->assertSee('Green Tea');
    }

    public function test_menu_details_can_be_rendered_in_modal(): void
    {
        $category = MenuCategory::create(['name' => 'Coffee']);
        $menu = Menu::create([
            'category_id' => $category->id,
            'name' => 'Kopi Susu',
            'description' => 'Kopi susu gula aren',
            'price' => 25000,
            'is_available' => true,
        ]);
        MenuVariant::create([
            'menu_id' => $menu->id,
            'name' => 'Large',
            'price' => 30000,
            'is_available' => true,
            'sort_order' => 1,
        ]);

        $this->actingAs($this->createUser('admin'))
            ->get(route('admin.all-menus.index'))
            ->assertOk()
            ->assertSee('id="menu-detail-modal"', false)
            ->assertSee('openMenuDetail')
            ->assertSee('Kopi Susu')
            ->assertSee('Coffee')
            ->assertSee('Kopi susu gula aren')
            ->assertSee('Large');
    }
}
