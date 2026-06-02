<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMenuRequest;
use App\Http\Requests\UpdateMenuRequest;
use App\Models\Menu;
use App\Models\MenuCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $categories = MenuCategory::orderBy('name')->get();
        $menus = Menu::with('category')
            ->when($request->query('category_id'), fn ($query, $categoryId) => $query->where('category_id', $categoryId))
            ->when($request->query('search'), fn ($query, $search) => $query->where('name', 'like', "%{$search}%"))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.menus.index', compact('categories', 'menus'));
    }

    public function storeCategory(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:menu_categories,slug'],
        ]);

        MenuCategory::create([
            'name' => $validated['name'],
            'slug' => $validated['slug'] ?: Str::slug($validated['name']),
        ]);

        return back()->with('success', 'Category created.');
    }

    public function destroyCategory(MenuCategory $category)
    {
        $category->delete();

        return back()->with('success', 'Category deleted.');
    }

    public function store(StoreMenuRequest $request)
    {
        $data = $request->validated();
        $data['is_best_seller'] = $request->boolean('is_best_seller');
        $data['is_active'] = $request->boolean('is_active', true);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('menus', 'public');
        }

        Menu::create($data);

        return back()->with('success', 'Menu item created.');
    }

    public function edit(Menu $menu)
    {
        return view('admin.menus.edit', [
            'menu' => $menu,
            'categories' => MenuCategory::orderBy('name')->get(),
        ]);
    }

    public function update(UpdateMenuRequest $request, Menu $menu)
    {
        $data = $request->validated();
        $data['is_best_seller'] = $request->boolean('is_best_seller');
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            if ($menu->image) {
                Storage::disk('public')->delete($menu->image);
            }

            $data['image'] = $request->file('image')->store('menus', 'public');
        }

        $menu->update($data);

        return redirect()->route('admin.menus.index')->with('success', 'Menu item updated.');
    }

    public function destroy(Menu $menu)
    {
        if ($menu->image) {
            Storage::disk('public')->delete($menu->image);
        }

        $menu->delete();

        return back()->with('success', 'Menu item deleted.');
    }

    public function toggle(Menu $menu)
    {
        $menu->update(['is_active' => ! $menu->is_active]);

        return back()->with('success', 'Menu visibility updated.');
    }

    public function bestseller(Menu $menu)
    {
        $menu->update(['is_best_seller' => ! $menu->is_best_seller]);

        return back()->with('success', 'Bestseller flag updated.');
    }
}
