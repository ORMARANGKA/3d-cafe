<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\MenuCategory;
use App\Models\MenuVariant;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $statistics = [
            'total_menus' => Menu::count(),
            'total_categories' => MenuCategory::count(),
            'total_variants' => MenuVariant::count(),
            'available_menus' => Menu::where('is_available', true)->count(),
        ];

        return view('admin.dashboard.index', compact('statistics'));
    }
}
