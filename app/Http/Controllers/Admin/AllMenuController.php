<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MenuCategory;
use App\Support\MenuPhoto;
use Illuminate\View\View;

class AllMenuController extends Controller
{
    public function index(): View
    {
        $categories = MenuCategory::with([
            'menus' => fn ($query) => $query
                ->with(['category', 'variants'])
                ->orderBy('name'),
        ])
            ->orderBy('name')
            ->get();

        $menuData = $categories
            ->flatMap(fn (MenuCategory $category) => $category->menus)
            ->map(fn ($menu) => [
                'id' => $menu->id,
                'name' => $menu->name,
                'category' => $menu->category?->name ?? $categories->firstWhere('id', $menu->category_id)?->name,
                'description' => $menu->description,
                'price' => $menu->price,
                'photo' => $menu->photo,
                'photo_url' => MenuPhoto::optimizedUrl($menu->photo),
                'is_available' => (bool) $menu->is_available,
                'variants' => $menu->variants->map(fn ($variant) => [
                    'name' => $variant->name,
                    'price' => $variant->price,
                    'is_available' => (bool) $variant->is_available,
                ])->values(),
            ])
            ->values();

        $menuCount = $categories->sum(fn (MenuCategory $category) => $category->menus->count());

        return view('admin.all-menus.index', compact('categories', 'menuData', 'menuCount'));
    }
}
