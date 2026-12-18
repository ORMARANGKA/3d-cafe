<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\MenuCategory;
use App\Models\MenuVariant;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'BREAKFAST / LUNCH / DINNER',
            'IKAN / CUMI / UDANG',
            'AYAM / CHICKEN',
            'SAYURAN',
            'SNACK',
            'COFFEE',
            'DRINK',
            'PURE JUICE',
        ];

        $categoryModels = [];

        foreach ($categories as $name) {
            $categoryModels[$name] = MenuCategory::create([
                'name' => $name,
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Format:
        | [Kategori, Nama, Harga, Catatan, Variasi]
        |--------------------------------------------------------------------------
        */

        $menus = [
            // BREAKFAST / LUNCH / DINNER
            ['BREAKFAST / LUNCH / DINNER', 'Nasi Goreng Telur', 25000],
            ['BREAKFAST / LUNCH / DINNER', 'Nasi Goreng Sosis', 25000],
            ['BREAKFAST / LUNCH / DINNER', 'Nasi Goreng Seafood', 35000],
            ['BREAKFAST / LUNCH / DINNER', 'Nasi Goreng Ayam', 35000],
            ['BREAKFAST / LUNCH / DINNER', 'Nasi Goreng Gila', 40000, 'Level 1–10'],
            ['BREAKFAST / LUNCH / DINNER', 'Mie Goreng Telur', 25000],
            ['BREAKFAST / LUNCH / DINNER', 'Mie Goreng Sosis', 25000],
            ['BREAKFAST / LUNCH / DINNER', 'Mie Goreng Seafood', 35000],
            ['BREAKFAST / LUNCH / DINNER', 'Mie Goreng Ayam', 35000],
            ['BREAKFAST / LUNCH / DINNER', 'Mie Goreng Gila', 40000, 'Level 1–10'],
            ['BREAKFAST / LUNCH / DINNER', 'Nasi Soup Ayam', 38000],
            ['BREAKFAST / LUNCH / DINNER', 'Nasi Goreng Lalapan', 35000],
            ['BREAKFAST / LUNCH / DINNER', 'Nasi Ayam Geprek Cabe Ijo/Merah 3D', 35000],
            ['BREAKFAST / LUNCH / DINNER', 'Nasi Ayam Bakar 3D', 35000],
            ['BREAKFAST / LUNCH / DINNER', 'Nasi Ayam Goreng Krispi Sambal Matah', 35000],
            ['BREAKFAST / LUNCH / DINNER', 'Nasi Putih', 8000],
            ['BREAKFAST / LUNCH / DINNER', 'Nasi 3T', 28000],
            ['BREAKFAST / LUNCH / DINNER', 'Nasi Ikan Kuah Asam', 38000],
            ['BREAKFAST / LUNCH / DINNER', 'Nasi Ayam Bakar (Ayam Kampung)', 45000],
            ['BREAKFAST / LUNCH / DINNER', 'Nasi Ayam Lalapan (Ayam Kampung)', 45000],
            ['BREAKFAST / LUNCH / DINNER', 'Nasi Ayam Geprek (Ayam Kampung)', 45000],

            // IKAN / CUMI / UDANG
            ['IKAN / CUMI / UDANG', 'Cumi Goreng Tepung', 25000],
            ['IKAN / CUMI / UDANG', 'Cumi Goreng Saus Asam Manis', 35000],
            ['IKAN / CUMI / UDANG', 'Udang Goreng Tepung', 25000],

            // AYAM / CHICKEN
            ['AYAM / CHICKEN', 'Ayam Goreng Lalapan', null, null, [
                ['Ayam Kampung', 40000],
                ['Ayam Biasa', 30000],
            ]],
            ['AYAM / CHICKEN', 'Ayam Bakar Lalapan', null, null, [
                ['Ayam Kampung', 40000],
                ['Ayam Biasa', 30000],
            ]],
            ['AYAM / CHICKEN', 'Ayam Geprek Cabe Ijo/Merah', null, null, [
                ['Ayam Kampung', 40000],
                ['Ayam Biasa', 30000],
            ]],
            ['AYAM / CHICKEN', 'Ayam Goreng Saus Asam Manis', null, null, [
                ['Ayam Kampung', 40000],
                ['Ayam Biasa', 30000],
            ]],
            ['AYAM / CHICKEN', 'Ayam Bumbu Kuning Daun Kemangi', null, null, [
                ['Ayam Kampung', 40000],
                ['Ayam Biasa', 30000],
            ]],
            ['AYAM / CHICKEN', 'Ayam Rica-rica', null, null, [
                ['Ayam Kampung', 40000],
                ['Ayam Biasa', 30000],
            ]],
            ['AYAM / CHICKEN', 'Tempe Tahu Goreng Tepung / Tanpa Tepung', null, null, [
                ['Dengan Tepung', 20000],
                ['Tanpa Tepung', 18000],
            ]],
            ['AYAM / CHICKEN', 'Tempe Tahu Telur', 20000],

            // SAYURAN
            ['SAYURAN', 'Cah Kangkung', 20000],
            ['SAYURAN', 'Kangkung Bunga Pepaya', 25000],
            ['SAYURAN', 'Bunga Pepaya', 25000],
            ['SAYURAN', 'Capcay', 25000],
            ['SAYURAN', 'Nasi Soup Ayam Kampung', 48000],
            ['SAYURAN', 'Soup Sayur', 27000],
            ['SAYURAN', 'Soup Ayam', 8000, 'Harga perlu dikonfirmasi.'],
            ['SAYURAN', 'Telur Dadar', 8000],
            ['SAYURAN', 'Telur Mata Sapi', 8000],

            // SNACK
            ['SNACK', 'Pisang Original', 15000],
            ['SNACK', 'Kentang + Nagget', 25000],
            ['SNACK', 'Kentang + Nagget Sosis', 38000],
            ['SNACK', 'Chicken + Kentang + Nagget', 45000],
            ['SNACK', 'Pisang Original + Kentang', 30000],
            ['SNACK', 'Roti Bakar Cokelat', 17000],
            ['SNACK', 'Roti Bakar Keju', 17000],
            ['SNACK', 'Roti Bakar Cokelat Keju', 22000],
            ['SNACK', 'Roti Bakar Srikaya', 17000],
            ['SNACK', 'Roti Bakar Strawberry', 17000],
            ['SNACK', 'Kentang', 15000],
            ['SNACK', 'Dimsum Ayam', 20000],
            ['SNACK', 'Chicken Ayam', 20000, 'Nama menu perlu dikonfirmasi.'],
            ['SNACK', 'Nagget Ayam', 20000],
            ['SNACK', 'Sukun Goreng', 20000],
            ['SNACK', 'Martabak Mie', 20000],
            ['SNACK', 'Dumpling Goreng / Kukus', null, null, [
                ['Goreng', 20000],
                ['Kukus', 20000],
            ]],
            ['SNACK', 'Kentang Chicken + Sosis', 45000],

            // COFFEE
            ['COFFEE', 'Caffe Latte', null, null, [
                ['Hot', 25000],
                ['Ice', 25000],
            ]],
            ['COFFEE', 'Cappuccino', null, null, [
                ['Hot', 25000],
                ['Ice', 25000],
            ]],
            ['COFFEE', 'Americano', null, null, [
                ['Hot', 20000],
                ['Ice', 20000],
            ]],
            ['COFFEE', 'V60', 22000],
            ['COFFEE', 'Vietnam Drip', 22000],
            ['COFFEE', 'Espresso', 15000],
            ['COFFEE', 'Kopi Susu', null, null, [
                ['Hot', null],
                ['Ice', null],
            ]],
            ['COFFEE', 'Ice Black Rose 3D Caffe', 25000],
            ['COFFEE', 'Matcha', null, null, [
                ['Hot', 22000],
                ['Ice', 22000],
            ]],
            ['COFFEE', 'Cokelat', null, null, [
                ['Hot', 22000],
                ['Ice', 22000],
            ]],
            ['COFFEE', 'Smoothies Regal', 25000],
            ['COFFEE', 'Oreo Blackust', 25000, 'Ejaan nama perlu dikonfirmasi.'],

            // DRINK
            ['DRINK', 'Ice Lychea Tea', 22000],
            ['DRINK', 'Ice Lychea Mint Tea', 25000],
            ['DRINK', 'Ice Lychea Spring', 25000],
            ['DRINK', 'Ice Orange Spring', 25000],
            ['DRINK', 'Ice Strawberry Spring', 25000],
            ['DRINK', 'Peach Yakult', 22000],
            ['DRINK', 'Thai Tea', 25000],
            ['DRINK', 'Mint Tea', 20000],
            ['DRINK', 'Mineral Botol', 8000],
            ['DRINK', 'Air', null, null, [
                ['Hangat', 2000],
                ['Ice', 2000],
            ]],

            // PURE JUICE
            ['PURE JUICE', 'Orange', 25000],
            ['PURE JUICE', 'Strawberry', 25000],
            ['PURE JUICE', 'Semangka', 25000],
            ['PURE JUICE', 'Naga', 25000],
            ['PURE JUICE', 'Mix Fruit (Tomato–Wortel–Orange)', 30000],
            ['PURE JUICE', 'Mix Fruit (Timun–Orange)', 30000],
            ['PURE JUICE', 'Mix Fruit (Strawberry–Orange)', 30000],
        ];

foreach ($menus as $row) {
    $category = $row[0];
    $name = $row[1];
    $price = $row[2];
    $description = $row[3] ?? null;
    $variants = $row[4] ?? [];

    $menu = Menu::create([
        'category_id' => $categoryModels[$category]->id,
        'name' => $name,
        'description' => $description,
        'price' => $price,
        'photo' => null,
        'is_available' => true,
    ]);

    foreach ($variants as $index => $variant) {
        MenuVariant::create([
            'menu_id' => $menu->id,
            'name' => $variant[0],
            'price' => $variant[1],
            'is_available' => true,
            'sort_order' => $index + 1,
        ]);
    }
}
    }
}