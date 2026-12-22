<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\MenuCategory;
use App\Models\MenuVariant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MenuSeeder extends Seeder
{
    private bool $tempeTahuSyncBlocked = false;
    private bool $tempeTahuSyncHandled = false;

    public function run(): void
    {
        $this->tempeTahuSyncBlocked = false;
        $this->tempeTahuSyncHandled = false;

        $categoryRenames = [
            'BREAKFAST / LUNCH / DINNER' => 'Makanan Utama',
            'IKAN / CUMI / UDANG' => 'Seafood',
            'AYAM / CHICKEN' => 'Olahan Ayam',
            'SAYURAN' => 'Sayuran & Lauk',
            'SNACK' => 'Snack',
            'COFFEE' => 'Coffee & Espresso',
            'DRINK' => 'Non-Coffee & Drinks',
            'PURE JUICE' => 'Pure Juice',
        ];

        $categories = [];

        foreach ($categoryRenames as $oldName => $newName) {
            $oldMatches = MenuCategory::whereRaw(
                'LOWER(name) = ?',
                [strtolower($oldName)]
            )->get();

            $newMatches = MenuCategory::whereRaw(
                'LOWER(name) = ?',
                [strtolower($newName)]
            )->get();

            if (
                $oldMatches->count() > 1 ||
                $newMatches->count() > 1 ||
                (
                    $oldMatches->isNotEmpty() &&
                    $newMatches->isNotEmpty() &&
                    $oldMatches->first()->id !== $newMatches->first()->id
                )
            ) {
                $this->command?->warn(
                    "Category conflict: '{$oldName}' / '{$newName}'. Synchronization stopped."
                );

                $categories[$newName] = null;
                continue;
            }

            if ($oldMatches->isNotEmpty()) {
                $category = $oldMatches->first();

                if ($category->name !== $newName) {
                    $category->name = $newName;
                    $category->save();
                }

                $categories[$newName] = $category;
                continue;
            }

            if ($newMatches->isNotEmpty()) {
                $categories[$newName] = $newMatches->first();
                continue;
            }

            $categories[$newName] = MenuCategory::create([
                'name' => $newName,
            ]);
        }

        $this->moveTempeTahuToSayuran($categories);

        $this->moveMenuBetweenCategories(
            $categories, 'Sayuran & Lauk', 'Makanan Utama',
            'Nasi Soup Ayam Kampung'
        );

        $this->moveMenuBetweenCategories(
            $categories, 'Sayuran & Lauk', 'Olahan Ayam',
            'Soup Ayam'
        );

        $this->moveMenuBetweenCategories(
            $categories, 'Olahan Ayam', 'Sayuran & Lauk',
            'Tempe Tahu Telur'
        );

        $this->moveMenuBetweenCategories(
            $categories, 'Coffee & Espresso', 'Non-Coffee & Drinks',
            'Matcha', ['MATCHA HOT/ICE']
        );

        $this->moveMenuBetweenCategories(
            $categories, 'Coffee & Espresso', 'Non-Coffee & Drinks',
            'Cokelat', ['COKELAT HOT/ICE']
        );

        $this->moveMenuBetweenCategories(
            $categories, 'Coffee & Espresso', 'Non-Coffee & Drinks',
            'Smoothies Regal', ['SMOOTHIESS REGAL']
        );

        $this->moveMenuBetweenCategories(
            $categories, 'Coffee & Espresso', 'Non-Coffee & Drinks',
            'Oreo Blackust', ['OREO BLACK LUST']
        );
        $menus = [
            'Makanan Utama' => [
                ['Nasi Goreng Telur', 25000],
                ['Nasi Goreng Sosis', 25000],
                ['Nasi Goreng Seafood', 35000],
                ['Nasi Goreng Ayam', 35000],
                ['Nasi Goreng Gila', 40000, [], 'Level 1–10'],
                ['Mie Goreng Telur', 25000],
                ['Mie Goreng Sosis', 25000],
                ['Mie Goreng Seafood', 35000],
                ['Mie Goreng Ayam', 35000],
                ['Mie Goreng Gila', 40000, [], 'Level 1–10'],
                ['Nasi Soup Ayam', 38000],
                ['Nasi Soup Ayam Kampung', 48000],
                ['Nasi Goreng Lalapan', 35000],
                ['Nasi Ayam Geprek Cabe Ijo/Merah 3D', 35000],
                ['Nasi Ayam Bakar 3D', 35000],
                ['Nasi Ayam Goreng Krispi Sambal Matah', 35000],
                ['Nasi Putih', 8000],
                ['Nasi 3T', 28000],
                ['Nasi Ikan Kuah Asam', 38000],
                ['Nasi Ayam Bakar (Ayam Kampung)', 45000],
                ['Nasi Ayam Lalapan (Ayam Kampung)', 45000],
                ['Nasi Ayam Geprek (Ayam Kampung)', 45000],
            ],
            'Seafood' => [
                ['Cumi Goreng Tepung', 25000],
                ['Cumi Goreng Saus Asam Manis', 35000],
                ['Udang Goreng Tepung', 25000],
            ],
            'Olahan Ayam' => [
                ['Ayam Goreng Lalapan', null, [['Kampung', 40000], ['Biasa', 30000]]],
                ['Ayam Bakar Lalapan', null, [['Kampung', 40000], ['Biasa', 30000]]],
                ['Ayam Geprek Cabe Ijo/Merah', null, [['Kampung', 40000], ['Biasa', 30000]]],
                ['Ayam Goreng Saus Asam Manis', null, [['Kampung', 40000], ['Biasa', 30000]]],
                ['Ayam Bumbu Kuning Daun Kemangi', null, [['Kampung', 40000], ['Biasa', 30000]]],
                ['Ayam Rica-rica', null, [['Kampung', 40000], ['Biasa', 30000]]],
                ['Soup Ayam', 8000],
            ],
            'Sayuran & Lauk' => [
                ['Cah Kangkung', 20000],
                ['Kangkung Bunga Pepaya', 25000],
                ['Bunga Pepaya', 25000],
                ['Capcay', 25000],
                ['Soup Sayur', 27000],
                ['Telur Dadar', 8000],
                ['Telur Mata Sapi', 8000],
                ['Tempe Tahu', null, [['Goreng Tepung', 20000], ['Tanpa Tepung', 18000]]],
                ['Tempe Tahu Telur', 20000],
            ],
            'Snack' => [
                ['Pisang Original', 15000],
                ['Kentang + Nugget', 25000],
                ['Kentang + Nugget Sosis', 38000],
                ['Chicken + Kentang + Nagget', 45000],
                ['Pisang Ori + Kentang', 30000],
                ['Roti Bakar Cokelat', 17000],
                ['Roti Bakar Keju', 17000],
                ['Roti Bakar Cokelat Keju', 22000],
                ['Roti Bakar Srikaya', 17000],
                ['Roti Bakar Stowberry', 17000],
                ['Kentang', 15000],
                ['Dimsum Ayam', 20000],
                ['Chicken Ayam', 20000],
                ['Nagget Ayam', 20000],
                ['Sukun Goreng', 20000],
                ['Martabak Mie', 20000],
                ['Dumpling', null, [['Goreng', 20000], ['Kukus', 20000]]],
                ['Kentang Chicken + Sosis', 45000],
            ],
            'Coffee & Espresso' => [
                ['CAFFE LATTE HOT/ICE', null, [['Hot', 25000], ['Ice', 25000]]],
                ['CAPPUCINO HOT/ICE', null, [['Hot', 25000], ['Ice', 25000]]],
                ['AMERICANO HOT/ICE', null, [['Hot', 20000], ['Ice', 20000]]],
                ['V60', 22000],
                ['VIETNAM DRIP', 22000],
                ['ESPRESSO', 15000],
                ['KOPI SUSU HOT/ICE', null, [['Hot', null], ['Ice', null]]],
                ['ICE BLACK ROSE 3D CAFFE', 25000],

            ],
            'Non-Coffee & Drinks' => [
                ['ICE LYCHEA TEA', 22000],
                ['ICE LYCHEA MINT TEA', 25000],
                ['ICE LYCHEA SPRING', 25000],
                ['ICE ORANGE SPRING', 25000],
                ['ICE STRAWBERRY SPRING', 25000],
                ['PEACH YAKULT', 22000],
                ['THAI TEA', 25000],
                ['MINT TEA', 20000],
                ['MINERAL BOTOL', 8000],
                ['AIR', null, [['Hangat', 2000], ['Ice', 2000]]],
                ['MATCHA HOT/ICE', null, [['Hot', 22000], ['Ice', 22000]]],
                ['COKELAT HOT/ICE', null, [['Hot', 22000], ['Ice', 22000]]],
                ['SMOOTHIESS REGAL', 25000],
                ['OREO BLACK LUST', 25000],
            ],
            'Pure Juice' => [
                ['ORANGE', 25000],
                ['STRAWBERRY', 25000],
                ['SEMANGKA', 25000],
                ['NAGA', 25000],
                ['MIX FRUIT (TOMATO-WORTEL-ORANGE)', 30000],
                ['MIX FRUIT (TIMUN-ORANGE)', 30000],
                ['MIX FRUIT (STRAWBERRY-ORANGE)', 30000],
            ],
        ];

        $aliases = [
            'Makanan Utama' => [
                'Nasi Goreng Gila' => ['Nasi Goreng Gila lev 1-10'],
                'Mie Goreng Gila' => ['Mie Goreng Gila lev 1-10'],
            ],
            'Snack' => [
                'Kentang + Nugget' => ['Kentang + Nagget'],
                'Kentang + Nugget Sosis' => ['Kentang + Nagget Sosis'],
                'Chicken + Kentang + Nagget' => ['Chicken + Kentang + Nugget'],
                'Nagget Ayam' => ['Nugget Ayam'],
                'Pisang Ori + Kentang' => ['Pisang Original + Kentang'],
                'Roti Bakar Stowberry' => ['Roti Bakar Strawberry'],
                'Dumpling' => ['Dumpling Goreng / Kukus'],
            ],
            'Coffee & Espresso' => [
                'CAFFE LATTE HOT/ICE' => ['Caffe Latte'],
                'CAPPUCINO HOT/ICE' => ['Cappuccino'],
                'AMERICANO HOT/ICE' => ['Americano'],
            ],
            'Non-Coffee & Drinks' => [
                'MATCHA HOT/ICE' => ['Matcha'],
                'COKELAT HOT/ICE' => ['Cokelat'],
                'SMOOTHIESS REGAL' => ['Smoothies Regal'],
                'OREO BLACK LUST' => ['Oreo Blackust'],
                'AIR' => ['AIR HANGAT / ICE'],
            ],
            'Pure Juice' => [
                'MIX FRUIT (TOMATO-WORTEL-ORANGE)' => ['Mix Fruit (Tomato–Wortel–Orange)'],
                'MIX FRUIT (TIMUN-ORANGE)' => ['Mix Fruit (Timun–Orange)'],
                'MIX FRUIT (STRAWBERRY-ORANGE)' => ['Mix Fruit (Strawberry–Orange)'],
            ],
        ];
        foreach ($menus as $categoryName => $categoryMenus) {
            if (! isset($categories[$categoryName]) || $categories[$categoryName] === null) {
                continue;
            }

            foreach ($categoryMenus as $row) {
                $name = trim($row[0]);
                $price = $row[1];
                $variants = $row[2] ?? [];
                $description = isset($row[3]) ? trim($row[3]) : null;

                if ($name === 'Tempe Tahu' && ($this->tempeTahuSyncBlocked || $this->tempeTahuSyncHandled)) {
                    continue;
                }

                $menu = $this->findOrCreateMenu(
                    $categories[$categoryName],
                    $name,
                    $aliases[$categoryName] ?? []
                );

                if (! $menu) {
                    continue;
                }

                $chickenNames = [
                    'Ayam Goreng Lalapan',
                    'Ayam Bakar Lalapan',
                    'Ayam Geprek Cabe Ijo/Merah',
                    'Ayam Goreng Saus Asam Manis',
                    'Ayam Bumbu Kuning Daun Kemangi',
                    'Ayam Rica-rica',
                ];
                $chickenConflict = false;
                if (in_array($name, $chickenNames, true)) {
                    foreach ([
                        'Kampung' => 'Ayam Kampung',
                        'Biasa' => 'Ayam Biasa',
                    ] as $canonicalVariant => $aliasVariant) {
                        $chickenVariants = $menu->variants()->get();
                        $canonicalVariants = $chickenVariants->filter(
                            fn (MenuVariant $variant) => strcasecmp(trim((string) $variant->name), trim($canonicalVariant)) === 0
                        );
                        $aliasVariants = $chickenVariants->filter(
                            fn (MenuVariant $variant) => strcasecmp(trim((string) $variant->name), trim($aliasVariant)) === 0
                        );
                        if ($canonicalVariants->count() > 1 || $aliasVariants->count() > 1) {
                            $this->command?->warn(
                                "Chicken menu '{$name}' has duplicate case-insensitive '{$canonicalVariant}'/{$aliasVariant} variants; item synchronization stopped."
                            );
                            $chickenConflict = true;
                            break;
                        }

                        if ($canonicalVariants->isNotEmpty() && $aliasVariants->isNotEmpty()) {
                            $this->command?->warn(
                                "Chicken menu '{$name}' has both '{$canonicalVariant}' and '{$aliasVariant}'; item synchronization stopped."
                            );
                            $chickenConflict = true;
                            break;
                        }
                    }
                }
                if ($chickenConflict) {
                    continue;
                }

                $menu->name = $name;
                // Seeder prices are defaults; preserve prices maintained by admin.
                // NULL means not yet configured; zero remains a valid price.
                if ($menu->wasRecentlyCreated || $menu->price === null) {
                    $menu->price = $price;
                }

                if ($description !== null && in_array($name, ['Nasi Goreng Gila', 'Mie Goreng Gila'], true)) {
                    if (blank($menu->description)) {
                        $menu->description = $description;
                    } elseif ($menu->description !== $description) {
                        $this->command?->warn(
                            "Gila menu '{$name}' has admin description '{$menu->description}' differing from '{$description}'; description was not changed."
                        );
                    }
                }

                $menu->save();

                foreach ($variants as $sortOrder => $variant) {
                    $variantName = $variant[0];
                    if (in_array($name, $chickenNames, true)) {
                        $chickenAlias = [
                            'Kampung' => 'Ayam Kampung',
                            'Biasa' => 'Ayam Biasa',
                        ][$variantName] ?? null;
                        if ($chickenAlias) {
                            $existingAliases = $menu->variants()->get()->filter(
                                fn (MenuVariant $existing) => strcasecmp(trim((string) $existing->name), trim($chickenAlias)) === 0
                            );
                            $canonicalVariants = $menu->variants()->get()->filter(
                                fn (MenuVariant $existing) => strcasecmp(trim((string) $existing->name), trim($variantName)) === 0
                            );
                            if ($existingAliases->count() === 1
                                && $canonicalVariants->isEmpty()) {
                                $existingAlias = $existingAliases->first();
                                $existingAlias->name = $variantName;
                                if ($existingAlias->price === null && $variant[1] !== null) {
                                    $existingAlias->price = $variant[1];
                                }
                                $existingAlias->save();
                            }

                            $canonicalVariant = $menu->variants()->get()->first(
                                fn (MenuVariant $existing) => strcasecmp(trim((string) $existing->name), trim($variantName)) === 0
                            );
                            if ($canonicalVariant
                                && $canonicalVariant->name !== $variantName
                                && $existingAliases->isEmpty()) {
                                $canonicalVariant->name = $variantName;
                                $canonicalVariant->save();
                            }
                        }
                    }

                    $existingVariant = $menu->variants()->get()->first(
                        fn (MenuVariant $existing) => strcasecmp(trim((string) $existing->name), trim($variantName)) === 0
                    );
                    if ($existingVariant) {
                        if ($existingVariant->price === null && $variant[1] !== null) {
                            $existingVariant->price = $variant[1];
                        }
                        $existingVariant->save();
                    } else {
                        MenuVariant::create([
                            'menu_id' => $menu->id,
                            'name' => $variantName,
                            'price' => $variant[1],
                            'is_available' => true,
                            'sort_order' => $sortOrder + 1,
                        ]);
                    }
                }

                $seededVariantNames = array_column($variants, 0);
                $obsolete = $menu->variants()
                    ->when($seededVariantNames !== [], fn ($query) => $query->whereNotIn('name', $seededVariantNames))
                    ->pluck('name');
                if ($obsolete->isNotEmpty()) {
                    $this->command?->warn(
                        "Manual review for obsolete variants on '{$name}': ".$obsolete->implode(', ')
                    );
                }
            }
        }
    }

    private function moveMenuBetweenCategories(
        array $categories,
        string $sourceKey,
        string $targetKey,
        string $canonicalName,
        array $aliases = []
    ): void {
        $sourceCategory = $categories[$sourceKey] ?? null;
        $targetCategory = $categories[$targetKey] ?? null;

        if (! $sourceCategory || ! $targetCategory) {
            throw new \RuntimeException(
                "Cannot move '{$canonicalName}': source or target category is unavailable."
            );
        }

        $names = array_map(
            fn (string $name) => mb_strtolower(trim($name)),
            array_merge([$canonicalName], $aliases)
        );

        $candidates = Menu::query()->get()->filter(
            fn (Menu $menu) => in_array(
                mb_strtolower(trim((string) $menu->name)),
                $names,
                true
            )
        )->unique('id');

        if ($candidates->count() > 1) {
            throw new \RuntimeException(
                "Multiple candidates found for '{$canonicalName}'. Synchronization stopped."
            );
        }

        if ($candidates->isEmpty()) {
            return;
        }

        $menu = $candidates->first();

        if ($menu->category_id === $targetCategory->id) {
            return;
        }

        if ($menu->category_id !== $sourceCategory->id) {
            throw new \RuntimeException(
                "Unexpected category for '{$canonicalName}'. Synchronization stopped."
            );
        }

        DB::transaction(function () use ($menu, $targetCategory) {
            $menu->category_id = $targetCategory->id;
            $menu->save();
        });

        $this->command?->info(
            "Moved '{$menu->name}' to '{$targetCategory->name}'."
        );
    }
    private function findOrCreateMenu(MenuCategory $category, string $name, array $aliases): ?Menu
    {
        $equivalentNames = array_map('trim', array_merge([trim($name)], $aliases[$name] ?? []));
        $candidates = Menu::where('category_id', $category->id)->get()->filter(
            fn (Menu $menu) => collect($equivalentNames)->contains(
                fn (string $equivalentName) => strcasecmp(trim((string) $menu->name), $equivalentName) === 0
            )
        )->unique('id');

        if ($candidates->count() > 1) {
            $this->command?->warn(
                "Multiple canonical/alias/case-insensitive candidates for '{$name}' exist in '{$category->name}'; item synchronization stopped."
            );
            return null;
        }

        if ($candidates->count() === 1) {
            $menu = $candidates->first();
            return $menu;
        }

        return Menu::create([
            'category_id' => $category->id,
            'name' => $name,
            'description' => null,
            'price' => null,
            'photo' => null,
            'is_available' => true,
        ]);
    }

    private function moveTempeTahuToSayuran($categories): void
    {
        $oldName = 'Tempe Tahu Goreng Tepung / Tanpa Tepung';
        $name = 'Tempe Tahu';

        if (! isset($categories['Olahan Ayam']) || ! isset($categories['Sayuran & Lauk'])) {
            $this->tempeTahuSyncBlocked = true;
            $this->command?->warn(
                "Tempe Tahu synchronization stopped because its source or target category is ambiguous."
            );
            return;
        }

        $sourceCategory = $categories['Olahan Ayam'];
        $targetCategory = $categories['Sayuran & Lauk'];

        $sourceMenus = Menu::where('category_id', $sourceCategory->id)->get()->filter(
            fn (Menu $menu) => strcasecmp(trim((string) $menu->name), trim($oldName)) === 0
                || strcasecmp(trim((string) $menu->name), trim($name)) === 0
        );
        $targetMenus = Menu::where('category_id', $targetCategory->id)->get()->filter(
            fn (Menu $menu) => strcasecmp(trim((string) $menu->name), trim($oldName)) === 0
                || strcasecmp(trim((string) $menu->name), trim($name)) === 0
        );

        $otherMenus = Menu::whereNotIn('category_id', [$sourceCategory->id, $targetCategory->id])->get()->filter(
            fn (Menu $menu) => strcasecmp(trim((string) $menu->name), trim($oldName)) === 0
                || strcasecmp(trim((string) $menu->name), trim($name)) === 0
        );

        if ($sourceMenus->count() + $targetMenus->count() > 1 || $otherMenus->isNotEmpty()) {
            $this->command?->warn(
                "Multiple or cross-category Tempe Tahu candidates found (including case variants); no move or rename was performed."
            );
            $this->tempeTahuSyncBlocked = true;
            return;
        }

        if ($sourceMenus->count() === 1 && $targetMenus->isEmpty()) {
            $source = $sourceMenus->first();
            $variants = $source->variants()->get();
            $alias = $variants->filter(
                fn (MenuVariant $variant) => strcasecmp(trim((string) $variant->name), 'Dengan Tepung') === 0
            );
            $canonical = $variants->filter(
                fn (MenuVariant $variant) => strcasecmp(trim((string) $variant->name), 'Goreng Tepung') === 0
            );
            $tanpa = $variants->filter(
                fn (MenuVariant $variant) => strcasecmp(trim((string) $variant->name), 'Tanpa Tepung') === 0
            );
            if ($alias->count() > 1 || $canonical->count() > 1 || $tanpa->count() > 1
                || ($alias->isNotEmpty() && $canonical->isNotEmpty())) {
                $this->command?->warn(
                    "Tempe Tahu source variant conflicts prevent category/name migration."
                );
                $this->tempeTahuSyncBlocked = true;
                return;
            }

            $this->synchronizeTempeTahuInTransaction($source, $targetCategory, $name);
            $this->tempeTahuSyncHandled = true;
        }

        if ($targetMenus->count() === 1 && $sourceMenus->isEmpty()) {
            $target = $targetMenus->first();
            $variants = $target->variants()->get();
            $alias = $variants->filter(
                fn (MenuVariant $variant) => strcasecmp(trim((string) $variant->name), 'Dengan Tepung') === 0
            );
            $canonical = $variants->filter(
                fn (MenuVariant $variant) => strcasecmp(trim((string) $variant->name), 'Goreng Tepung') === 0
            );
            $tanpa = $variants->filter(
                fn (MenuVariant $variant) => strcasecmp(trim((string) $variant->name), 'Tanpa Tepung') === 0
            );
            if ($alias->count() > 1 || $canonical->count() > 1 || $tanpa->count() > 1
                || ($alias->isNotEmpty() && $canonical->isNotEmpty())) {
                $this->command?->warn(
                    "Tempe Tahu target variant conflicts prevent name migration."
                );
                $this->tempeTahuSyncBlocked = true;
                return;
            }

            $this->synchronizeTempeTahuInTransaction($target, $targetCategory, $name);
            $this->tempeTahuSyncHandled = true;
        }

        if ($sourceMenus->isEmpty() && $targetMenus->isEmpty()) {
            DB::transaction(function () use ($targetCategory, $name) {
                $menu = Menu::create([
                    'category_id' => $targetCategory->id,
                    'name' => $name,
                    'description' => null,
                    'price' => null,
                    'photo' => null,
                    'is_available' => true,
                ]);

                $this->createTempeTahuVariants($menu);
            });
            $this->tempeTahuSyncHandled = true;
        }
    }

    private function synchronizeTempeTahuInTransaction(Menu $menu, MenuCategory $category, string $name): void
    {
        DB::transaction(function () use ($menu, $category, $name) {
            $menu->category_id = $category->id;
            $menu->name = $name;
            $menu->save();

            $variants = $menu->variants()->get();
            $alias = $variants->first(
                fn (MenuVariant $variant) => strcasecmp(trim((string) $variant->name), 'Dengan Tepung') === 0
            );
            $canonical = $variants->first(
                fn (MenuVariant $variant) => strcasecmp(trim((string) $variant->name), 'Goreng Tepung') === 0
            );

            if ($alias) {
                $alias->name = 'Goreng Tepung';
                if ($alias->price === null) {
                    $alias->price = 20000;
                }
                $alias->save();
            } elseif ($canonical) {
                $canonical->name = 'Goreng Tepung';
                if ($canonical->price === null) {
                    $canonical->price = 20000;
                }
                $canonical->save();
            } else {
                MenuVariant::create([
                    'menu_id' => $menu->id,
                    'name' => 'Goreng Tepung',
                    'price' => 20000,
                    'is_available' => true,
                    'sort_order' => 1,
                ]);
            }

            $tanpa = $menu->variants()->get()->first(
                fn (MenuVariant $variant) => strcasecmp(trim((string) $variant->name), 'Tanpa Tepung') === 0
            );
            if ($tanpa) {
                $tanpa->name = 'Tanpa Tepung';
                if ($tanpa->price === null) {
                    $tanpa->price = 18000;
                }
                $tanpa->save();
            } else {
                MenuVariant::create([
                    'menu_id' => $menu->id,
                    'name' => 'Tanpa Tepung',
                    'price' => 18000,
                    'is_available' => true,
                    'sort_order' => 2,
                ]);
            }
        });
    }

    private function createTempeTahuVariants(Menu $menu): void
    {
        MenuVariant::create([
            'menu_id' => $menu->id,
            'name' => 'Goreng Tepung',
            'price' => 20000,
            'is_available' => true,
            'sort_order' => 1,
        ]);
        MenuVariant::create([
            'menu_id' => $menu->id,
            'name' => 'Tanpa Tepung',
            'price' => 18000,
            'is_available' => true,
            'sort_order' => 2,
        ]);
    }
}
