<?php

namespace App\Http\Controllers;

use App\Models\MenuCategory;
use Illuminate\View\View;

class PublicMenuController extends Controller
{
    public function index(): View
    {
        $categories = MenuCategory::with([
            'menus' => fn ($query) => $query
                ->where('is_available', true)
                ->with(['category', 'variants'])
                ->orderBy('name'),
        ])
            ->orderBy('name')
            ->get();

        return view('menus.public', compact('categories'));
    }
}
