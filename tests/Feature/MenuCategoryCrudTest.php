<?php

namespace Tests\Feature;

use App\Models\Menu;
use App\Models\MenuCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MenuCategoryCrudTest extends TestCase
{
    use RefreshDatabase;

    private function createUser(string $role = 'admin'): User
    {
        return User::create([
            'name' => ucfirst($role) . ' Test',
            'email' => $role . '@category.test',
            'password' => 'PasswordTest123!',
            'role' => $role,
        ]);
    }

    private function createMenu(MenuCategory $category, string $name): Menu
    {
        return Menu::create([
            'category_id' => $category->id,
            'name' => $name,
            'description' => 'Deskripsi menu',
            'price' => 10000,
            'is_available' => true,
        ]);
    }

    public function test_admin_can_open_category_page(): void
    {
        $this->actingAs($this->createUser('admin'))
            ->get(route('admin.categories.index'))
            ->assertOk()
            ->assertSee('Pengaturan Kategori');
    }

    public function test_guest_cannot_open_category_page(): void
    {
        $this->get(route('admin.categories.index'))
            ->assertRedirect(route('login'));
    }

    public function test_staff_cannot_open_category_page(): void
    {
        $this->actingAs($this->createUser('staff'))
            ->get(route('admin.categories.index'))
            ->assertForbidden();
    }

    public function test_admin_can_add_category(): void
    {
        $this->actingAs($this->createUser('admin'))
            ->post(route('admin.categories.store'), ['name' => '  Makanan  '])
            ->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseHas('menu_categories', ['name' => 'Makanan']);
    }

    public function test_category_name_must_be_unique(): void
    {
        MenuCategory::create(['name' => 'Coffee']);

        $this->actingAs($this->createUser('admin'))
            ->from(route('admin.categories.index'))
            ->post(route('admin.categories.store'), ['name' => 'Coffee'])
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHasErrors('name');
    }

    public function test_admin_can_update_category_name(): void
    {
        $category = MenuCategory::create(['name' => 'Coffee']);

        $this->actingAs($this->createUser('admin'))
            ->put(route('admin.categories.update', $category), ['name' => '  Minuman  '])
            ->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseHas('menu_categories', ['id' => $category->id, 'name' => 'Minuman']);
    }

    public function test_admin_can_delete_empty_category(): void
    {
        $category = MenuCategory::create(['name' => 'Kosong']);

        $this->actingAs($this->createUser('admin'))
            ->delete(route('admin.categories.destroy', $category))
            ->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseMissing('menu_categories', ['id' => $category->id]);
    }

    public function test_category_with_menus_cannot_be_deleted_without_destination(): void
    {
        $source = MenuCategory::create(['name' => 'Coffee']);
        $this->createMenu($source, 'Latte');

        $this->actingAs($this->createUser('admin'))
            ->from(route('admin.categories.index'))
            ->delete(route('admin.categories.destroy', $source))
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHasErrors('target_category_id');

        $this->assertDatabaseHas('menu_categories', ['id' => $source->id]);
    }

    public function test_menus_are_moved_before_source_category_is_deleted(): void
    {
        $source = MenuCategory::create(['name' => 'Coffee']);
        $target = MenuCategory::create(['name' => 'Minuman']);
        $menu = $this->createMenu($source, 'Latte');

        $this->actingAs($this->createUser('admin'))
            ->delete(route('admin.categories.destroy', $source), [
                'target_category_id' => $target->id,
            ])
            ->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseMissing('menu_categories', ['id' => $source->id]);
        $this->assertDatabaseHas('menus', ['id' => $menu->id, 'category_id' => $target->id]);
    }

    public function test_move_fails_safely_when_destination_has_menu_name_conflict(): void
    {
        $source = MenuCategory::create(['name' => 'Coffee']);
        $target = MenuCategory::create(['name' => 'Minuman']);
        $sourceMenu = $this->createMenu($source, 'Latte');
        $this->createMenu($target, 'Latte');

        $this->actingAs($this->createUser('admin'))
            ->from(route('admin.categories.index'))
            ->delete(route('admin.categories.destroy', $source), [
                'target_category_id' => $target->id,
            ])
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHasErrors('target_category_id');

        $this->assertDatabaseHas('menu_categories', ['id' => $source->id]);
        $this->assertDatabaseHas('menus', ['id' => $sourceMenu->id, 'category_id' => $source->id]);
    }

    public function test_category_cannot_be_moved_to_itself(): void
    {
        $source = MenuCategory::create(['name' => 'Coffee']);
        $menu = $this->createMenu($source, 'Latte');

        $this->actingAs($this->createUser('admin'))
            ->from(route('admin.categories.index'))
            ->delete(route('admin.categories.destroy', $source), [
                'target_category_id' => $source->id,
            ])
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHasErrors('target_category_id');

        $this->assertDatabaseHas('menu_categories', ['id' => $source->id]);
        $this->assertDatabaseHas('menus', ['id' => $menu->id, 'category_id' => $source->id]);
    }
}
