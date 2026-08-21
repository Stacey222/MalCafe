<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Gallery;
use App\Models\Menu;
use App\Models\MenuCategory;
use App\Models\News;
use App\Models\Promo;
use App\Models\Testimonial;
use App\Models\WebsiteSetting;
use Illuminate\Support\Carbon;

class HomeController extends Controller
{
    public function __invoke()
    {
        $today = Carbon::today();

        return view('frontend.home.index', [
            'settings' => WebsiteSetting::current(),
            'featuredMenus' => Menu::with('category')
                ->where('is_best_seller', true)
                ->where('is_active', true)
                ->latest()
                ->take(6)
                ->get(),
            'menuCategories' => MenuCategory::withCount(['menus' => fn ($query) => $query->where('is_active', true)])
                ->orderBy('name')
                ->take(4)
                ->get(),
            'promos' => Promo::query()
                ->where('is_active', true)
                ->whereDate('start_date', '<=', $today)
                ->whereDate('end_date', '>=', $today)
                ->latest()
                ->take(3)
                ->get(),
            'galleries' => Gallery::latest()->take(6)->get(),
            'events' => Event::where('is_active', true)->latest()->take(6)->get(),
            'newsItems' => News::where('is_published', true)->latest()->take(3)->get(),
            'testimonials' => Testimonial::latest()->take(3)->get(),
        ]);
    }
}
