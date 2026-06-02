<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\MenuCategory;
use App\Models\WebsiteSetting;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function __invoke(Request $request)
    {
        $categories = MenuCategory::orderBy('name')->get();
        $activeCategory = $request->query('category');

        $menus = Menu::with('category')
            ->where('is_active', true)
            ->when($activeCategory, fn ($query) => $query->whereHas('category', fn ($category) => $category->where('slug', $activeCategory)))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('frontend.menu.index', [
            'settings' => WebsiteSetting::current(),
            'categories' => $categories,
            'menus' => $menus,
            'activeCategory' => $activeCategory,
        ]);
    }
}
