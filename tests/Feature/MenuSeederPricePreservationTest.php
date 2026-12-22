<?php

namespace Tests\Feature;

use App\Models\Menu;
use App\Models\MenuVariant;
use Database\Seeders\MenuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MenuSeederPricePreservationTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_preserves_admin_menu_and_variant_prices_including_zero(): void
    {
        $this->seed(MenuSeeder::class);

        $menu = Menu::where('name', 'Nasi Goreng Telur')->firstOrFail();
        $menu->update(['price' => 12345]);

        $zeroMenu = Menu::where('name', 'Nasi Goreng Sosis')->firstOrFail();
        $zeroMenu->update(['price' => 0]);

        $chicken = Menu::where('name', 'Ayam Goreng Lalapan')->firstOrFail();

        $variant = MenuVariant::where('menu_id', $chicken->id)
            ->where('name', 'Kampung')
            ->firstOrFail();

        $variant->update(['price' => 45678]);

        $menuCount = Menu::count();
        $variantCount = MenuVariant::count();

        $this->seed(MenuSeeder::class);

        $this->assertEquals(12345, (float) $menu->fresh()->price);
        $this->assertEquals(0, (float) $zeroMenu->fresh()->price);
        $this->assertEquals(45678, (float) $variant->fresh()->price);

        $this->assertSame($menuCount, Menu::count());
        $this->assertSame($variantCount, MenuVariant::count());
    }

    public function test_seeder_fills_null_prices_from_seed_defaults(): void
    {
        $this->seed(MenuSeeder::class);

        $menu = Menu::where('name', 'Nasi Goreng Telur')->firstOrFail();
        $menu->update(['price' => null]);

        $chicken = Menu::where('name', 'Ayam Goreng Lalapan')->firstOrFail();

        $variant = MenuVariant::where('menu_id', $chicken->id)
            ->where('name', 'Kampung')
            ->firstOrFail();

        $variant->update(['price' => null]);

        $this->seed(MenuSeeder::class);

        $this->assertEquals(25000, (float) $menu->fresh()->price);
        $this->assertEquals(40000, (float) $variant->fresh()->price);
    }
}