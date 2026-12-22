<?php

namespace Tests\Feature;

use App\Models\Menu;
use App\Models\MenuCategory;
use App\Models\MenuVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MenuSearchTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin-search@example.test',
            'password' => 'PasswordTest123!',
            'role' => 'admin',
        ]);

        $this->actingAs($admin);
    }

    private function createCategory(string $name): MenuCategory
    {
        return MenuCategory::create([
            'name' => $name,
        ]);
    }

    private function createMenu(
        MenuCategory $category,
        string $name
    ): Menu {
        return Menu::create([
            'category_id' => $category->id,
            'name' => $name,
            'description' => 'Plain sample text',
            'price' => 20000,
            'is_available' => true,
        ]);
    }

    public function test_search_finds_partial_word(): void
    {
        $category = $this->createCategory('COFFEE');
        $this->createMenu($category, 'LATTE');

        $this->get(route('admin.menus.index', ['q' => 'late']))
            ->assertOk()
            ->assertSee('LATTE');
    }

    public function test_search_finds_single_character(): void
    {
        $category = $this->createCategory('COFFEE');

        $this->createMenu($category, 'KOPI SUSU');
        $this->createMenu($category, 'ORANGE JUICE');

        $this->get(route('admin.menus.index', ['q' => 'k']))
            ->assertOk()
            ->assertSee('KOPI SUSU')
            ->assertDontSee('ORANGE JUICE');
    }

    public function test_search_can_tolerate_typo_in_kopi(): void
    {
        $category = $this->createCategory('COFFEE');
        $this->createMenu($category, 'KOPI SUSU');

        $this->get(route('admin.menus.index', ['q' => 'kpi']))
            ->assertOk()
            ->assertSee('KOPI SUSU');
    }

    public function test_search_can_tolerate_typo_in_cappuccino(): void
    {
        $category = $this->createCategory('COFFEE');
        $this->createMenu($category, 'CAPPUCCINO');

        $this->get(route('admin.menus.index', ['q' => 'capuccino']))
            ->assertOk()
            ->assertSee('CAPPUCCINO');
    }

    public function test_search_finds_menu_by_category_name(): void
    {
        $category = $this->createCategory('SPECIAL DRINKS');
        $this->createMenu($category, 'HOUSE BLEND');

        $this->get(route('admin.menus.index', ['q' => 'SPECIAL']))
            ->assertOk()
            ->assertSee('HOUSE BLEND');
    }

    public function test_search_finds_menu_by_variant_name(): void
    {
        $category = $this->createCategory('COFFEE');
        $menu = $this->createMenu($category, 'HOUSE COFFEE');

        MenuVariant::create([
            'menu_id' => $menu->id,
            'name' => 'EXTRA LARGE',
            'price' => 30000,
            'is_available' => true,
            'sort_order' => 1,
        ]);

        $this->get(route('admin.menus.index', ['q' => 'EXTRA']))
            ->assertOk()
            ->assertSee('HOUSE COFFEE');
    }
}