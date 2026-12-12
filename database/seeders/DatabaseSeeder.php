<?php

namespace Database\Seeders;

use App\Models\Gallery;
use App\Models\Ingredient;
use App\Models\Menu;
use App\Models\MenuCategory;
use App\Models\SiteSetting;
use App\Models\StockLog;
use App\Models\User;
use App\Models\VipBooking;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Users (Admin & Staff)
        $admin = User::create([
            'name' => 'Admin 3d Caffe',
            'email' => 'admin@3dcaffe.id',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $staff = User::create([
            'name' => 'Barista Raka',
            'email' => 'staff@3dcaffe.id',
            'password' => Hash::make('password123'),
            'role' => 'staff',
        ]);

        // 2. Menu Categories
        $kopi = MenuCategory::create(['name' => 'Coffee']);
        $nonKopi = MenuCategory::create(['name' => 'Non-Coffee']);
        $makanan = MenuCategory::create(['name' => 'Pastry & Snack']);

        // 3. Menus
        Menu::create([
            'category_id' => $kopi->id,
            'name' => 'Kopi Susu Gula Aren 3D',
            'description' => 'Espresso house blend dengan susu segar dan gula aren organik.',
            'price' => 22000,
            'photo' => 'menus/kopi-susu-gula-aren.jpg',
            'is_available' => true,
        ]);

        Menu::create([
            'category_id' => $kopi->id,
            'name' => 'Iced Americano',
            'description' => 'Double shot espresso Arabika dengan air dingin.',
            'price' => 18000,
            'photo' => 'menus/iced-americano.jpg',
            'is_available' => true,
        ]);

        Menu::create([
            'category_id' => $kopi->id,
            'name' => 'Caffe Latte',
            'description' => 'Espresso lembut berpadu steamed milk creamy.',
            'price' => 24000,
            'photo' => 'menus/caffe-latte.jpg',
            'is_available' => true,
        ]);

        Menu::create([
            'category_id' => $nonKopi->id,
            'name' => 'Matcha Latte',
            'description' => 'Bubuk matcha autentik dengan susu segar.',
            'price' => 25000,
            'photo' => 'menus/matcha-latte.jpg',
            'is_available' => true,
        ]);

        Menu::create([
            'category_id' => $makanan->id,
            'name' => 'Butter Croissant',
            'description' => 'Croissant renyah berlapis mentega hangat.',
            'price' => 20000,
            'photo' => 'menus/butter-croissant.jpg',
            'is_available' => true,
        ]);

        Menu::create([
            'category_id' => $makanan->id,
            'name' => 'Kentang Goreng Truffle',
            'description' => 'Kentang goreng renyah dengan aroma truffle dan keju.',
            'price' => 23000,
            'photo' => 'menus/french-fries.jpg',
            'is_available' => true,
        ]);

        // 4. Ingredients
        $bijiKopi = Ingredient::create([
            'code' => 'BHN-001',
            'name' => 'Biji Kopi House Blend',
            'unit' => 'gram',
            'current_stock' => 5000,
            'min_stock' => 1000,
        ]);

        $susuUht = Ingredient::create([
            'code' => 'BHN-002',
            'name' => 'Susu UHT Full Cream',
            'unit' => 'ml',
            'current_stock' => 12000,
            'min_stock' => 3000,
        ]);

        $gulaAren = Ingredient::create([
            'code' => 'BHN-003',
            'name' => 'Gula Aren Cair',
            'unit' => 'ml',
            'current_stock' => 3500,
            'min_stock' => 800,
        ]);

        $bubukMatcha = Ingredient::create([
            'code' => 'BHN-004',
            'name' => 'Bubuk Matcha',
            'unit' => 'gram',
            'current_stock' => 1200,
            'min_stock' => 300,
        ]);

        // 5. Stock Logs
        StockLog::create([
            'ingredient_id' => $bijiKopi->id,
            'user_id' => $admin->id,
            'type' => 'in',
            'quantity' => 5000,
            'stock_before' => 0,
            'stock_after' => 5000,
            'note' => 'Stok awal pembelian roastery minggu ini',
            'created_at' => now(),
        ]);

        StockLog::create([
            'ingredient_id' => $susuUht->id,
            'user_id' => $staff->id,
            'type' => 'out',
            'quantity' => 1000,
            'stock_before' => 13000,
            'stock_after' => 12000,
            'note' => 'Pemakaian operasional shift pagi',
            'created_at' => now(),
        ]);

        // 6. VIP Bookings
        VipBooking::create([
            'user_id' => $staff->id,
            'customer_name' => 'Budi Santoso',
            'customer_phone' => '081234567891',
            'room_name' => 'VIP Room 3D',
            'booking_date' => now()->addDay()->toDateString(),
            'start_time' => '14:00:00',
            'end_time' => '17:00:00',
            'guest_count' => 8,
            'total_price' => 250000,
            'status' => 'confirmed',
            'notes' => 'Meeting komunitas & pesan kopi susu gula aren',
        ]);

        VipBooking::create([
            'user_id' => $staff->id,
            'customer_name' => 'Siti Aminah',
            'customer_phone' => '081234567892',
            'room_name' => 'VIP Room 3D',
            'booking_date' => now()->addDays(2)->toDateString(),
            'start_time' => '18:30:00',
            'end_time' => '21:00:00',
            'guest_count' => 10,
            'total_price' => 300000,
            'status' => 'pending',
            'notes' => 'Acara kumpul keluarga kecil',
        ]);

        // 7. Galleries
        Gallery::create([
            'image_path' => 'galleries/interior-3d-caffe.jpg',
            'caption' => 'Suasana ruang indoor nyaman di 3d Caffe',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        Gallery::create([
            'image_path' => 'galleries/bar-espresso.jpg',
            'caption' => 'Area coffee bar dan mesin espresso 3d Caffe',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        // 8. Site Settings
        SiteSetting::create([
            'setting_key' => 'cafe_name',
            'setting_value' => '3d Caffe',
            'updated_by' => $admin->id,
        ]);

        SiteSetting::create([
            'setting_key' => 'opening_hours',
            'setting_value' => 'Senin - Minggu, 08.00 - 22.00 WITA',
            'updated_by' => $admin->id,
        ]);

        SiteSetting::create([
            'setting_key' => 'whatsapp_number',
            'setting_value' => '081234567890',
            'updated_by' => $admin->id,
        ]);
    }
}