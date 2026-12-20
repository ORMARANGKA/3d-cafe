<?php

namespace Tests\Feature;

use App\Models\Menu;
use App\Models\MenuCategory;
use App\Models\MenuVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MenuCrudTest extends TestCase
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

    private function createCategory(string $name = 'COFFEE'): MenuCategory
    {
        return MenuCategory::create([
            'name' => $name,
        ]);
    }

    private function createMenu(
        MenuCategory $category,
        string $name = 'ICE COFFEE',
        ?string $price = '20000'
    ): Menu {
        return Menu::create([
            'category_id' => $category->id,
            'name' => $name,
            'description' => 'Menu test',
            'price' => $price,
            'is_available' => true,
        ]);
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs($this->createUser('admin'));
    }

    public function test_admin_can_view_menu_index(): void
    {
        $category = $this->createCategory();
        $menu = $this->createMenu($category);

        $this->get(route('admin.menus.index'))
            ->assertOk()
            ->assertSee('Manajemen Menu')
            ->assertSee($menu->name)
            ->assertSee($category->name);
    }

    public function test_admin_can_search_and_filter_menus(): void
    {
        $coffee = $this->createCategory('COFFEE');
        $drink = $this->createCategory('DRINK');

        $this->createMenu($coffee, 'ICE COFFEE');
        $this->createMenu($drink, 'ORANGE JUICE');

        $this->get(route('admin.menus.index', [
            'q' => 'COFFEE',
            'category_id' => $coffee->id,
            'availability' => 'available',
        ]))
            ->assertOk()
            ->assertSee('ICE COFFEE')
            ->assertDontSee('ORANGE JUICE');
    }

    public function test_admin_can_open_create_menu_page(): void
    {
        $this->createCategory();

        $this->get(route('admin.menus.create'))
            ->assertOk()
            ->assertSee('Tambah Menu')
            ->assertSee('Nama Menu');
    }

    public function test_admin_can_store_valid_menu(): void
    {
        $category = $this->createCategory();

        $this->post(route('admin.menus.store'), [
            'category_id' => $category->id,
            'name' => 'CAPPUCCINO',
            'description' => 'Coffee milk',
            'price' => '25000',
            'is_available' => '1',
        ])
            ->assertRedirect(route('admin.menus.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('menus', [
            'category_id' => $category->id,
            'name' => 'CAPPUCCINO',
            'price' => '25000.00',
            'is_available' => true,
        ]);
    }

    public function test_admin_can_store_menu_without_base_price(): void
    {
        $category = $this->createCategory();

        $this->post(route('admin.menus.store'), [
            'category_id' => $category->id,
            'name' => 'TEA VARIANT',
            'price' => '',
            'is_available' => '1',
        ])
            ->assertRedirect(route('admin.menus.index'));

        $this->assertDatabaseHas('menus', [
            'name' => 'TEA VARIANT',
            'price' => null,
        ]);
    }

    public function test_empty_menu_form_is_rejected(): void
    {
        $this->from(route('admin.menus.create'))
            ->post(route('admin.menus.store'), [])
            ->assertRedirect(route('admin.menus.create'))
            ->assertSessionHasErrors([
                'category_id',
                'name',
            ]);

        $this->assertDatabaseCount('menus', 0);
    }

    public function test_duplicate_menu_name_in_same_category_is_rejected(): void
    {
        $category = $this->createCategory();

        $this->createMenu($category, 'ICE LATTE');

        $this->from(route('admin.menus.create'))
            ->post(route('admin.menus.store'), [
                'category_id' => $category->id,
                'name' => 'ICE LATTE',
                'price' => '22000',
                'is_available' => '1',
            ])
            ->assertRedirect(route('admin.menus.create'))
            ->assertSessionHasErrors('name');

        $this->assertDatabaseCount('menus', 1);
    }

    public function test_same_menu_name_in_different_categories_is_allowed(): void
    {
        $coffee = $this->createCategory('COFFEE');
        $drink = $this->createCategory('DRINK');

        $this->createMenu($coffee, 'ICE TEA');

        $this->post(route('admin.menus.store'), [
            'category_id' => $drink->id,
            'name' => 'ICE TEA',
            'price' => '15000',
            'is_available' => '1',
        ])
            ->assertRedirect(route('admin.menus.index'));

        $this->assertDatabaseCount('menus', 2);
    }

    public function test_admin_can_update_menu_without_changing_its_name(): void
    {
        $category = $this->createCategory();
        $menu = $this->createMenu($category, 'MATCHA');

        $this->put(route('admin.menus.update', $menu), [
            'category_id' => $category->id,
            'name' => 'MATCHA',
            'description' => 'Updated description',
            'price' => '28000',
            'is_available' => '1',
        ])
            ->assertRedirect(route('admin.menus.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('menus', [
            'id' => $menu->id,
            'name' => 'MATCHA',
            'description' => 'Updated description',
            'price' => '28000.00',
        ]);
    }

    public function test_admin_can_update_menu_details(): void
    {
        $category = $this->createCategory();
        $menu = $this->createMenu($category, 'OLD NAME');

        $this->put(route('admin.menus.update', $menu), [
            'category_id' => $category->id,
            'name' => 'NEW NAME',
            'description' => 'New description',
            'price' => '30000',
            'is_available' => '0',
        ])
            ->assertRedirect(route('admin.menus.index'));

        $this->assertDatabaseHas('menus', [
            'id' => $menu->id,
            'name' => 'NEW NAME',
            'is_available' => false,
        ]);
    }

    public function test_admin_can_upload_menu_photo(): void
    {
        Storage::fake('public');

        $category = $this->createCategory();

        $this->post(route('admin.menus.store'), [
            'category_id' => $category->id,
            'name' => 'PHOTO MENU',
            'price' => '20000',
            'is_available' => '1',
            'photo' => UploadedFile::fake()->image('menu.jpg'),
        ])
            ->assertRedirect(route('admin.menus.index'));

        $menu = Menu::where('name', 'PHOTO MENU')->firstOrFail();

        $this->assertNotNull($menu->photo);
        Storage::disk('public')->assertExists($menu->photo);
    }

    public function test_admin_can_delete_menu_and_its_variants(): void
    {
        $category = $this->createCategory();
        $menu = $this->createMenu($category);

        $variant = MenuVariant::create([
            'menu_id' => $menu->id,
            'name' => 'LARGE',
            'price' => '25000',
            'is_available' => true,
            'sort_order' => 1,
        ]);

        $this->delete(route('admin.menus.destroy', $menu))
            ->assertRedirect(route('admin.menus.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('menus', [
            'id' => $menu->id,
        ]);

        $this->assertDatabaseMissing('menu_variants', [
            'id' => $variant->id,
        ]);
    }

    public function test_staff_cannot_access_menu_crud(): void
    {
        $category = $this->createCategory();
        $menu = $this->createMenu($category);

        $this->actingAs($this->createUser('staff'));

        $this->get(route('admin.menus.index'))->assertForbidden();
        $this->get(route('admin.menus.create'))->assertForbidden();

        $this->post(route('admin.menus.store'), [])->assertForbidden();

        $this->get(route('admin.menus.edit', $menu))->assertForbidden();

        $this->put(route('admin.menus.update', $menu), [])->assertForbidden();

        $this->delete(route('admin.menus.destroy', $menu))->assertForbidden();
    }

    public function test_guest_cannot_access_menu_crud(): void
    {
        $category = $this->createCategory();
        $menu = $this->createMenu($category);

        auth()->logout();

        $this->get(route('admin.menus.index'))
            ->assertRedirect(route('login'));

        $this->get(route('admin.menus.create'))
            ->assertRedirect(route('login'));

        $this->post(route('admin.menus.store'), [])
            ->assertRedirect(route('login'));

        $this->get(route('admin.menus.edit', $menu))
            ->assertRedirect(route('login'));

        $this->put(route('admin.menus.update', $menu), [])
            ->assertRedirect(route('login'));

        $this->delete(route('admin.menus.destroy', $menu))
            ->assertRedirect(route('login'));
    }
}