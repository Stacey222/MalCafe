@extends('admin.layouts.app')

@section('title', 'Menu - MalCafe Admin')
@section('page_title', 'Menu')

@section('content')
<div class="grid gap-6 xl:grid-cols-[.85fr_1.15fr]">
    <div class="space-y-6">
        <form method="POST" action="{{ route('admin.menus.categories.store') }}" class="rounded-md border border-stone-200 bg-white p-5 shadow-sm">
            @csrf
            <h2 class="font-semibold">Add category</h2>
            <div class="mt-4 grid gap-3">
                <input name="name" class="rounded-md border-stone-300" placeholder="Category name" required>
                <input name="slug" class="rounded-md border-stone-300" placeholder="Slug optional">
                <button class="btn btn-primary btn-block">
                    <i class="fas fa-save fa-sm mr-1"></i> Save category
                </button>
            </div>
        </form>

        <div class="rounded-md border border-stone-200 bg-white p-5 shadow-sm">
            <h2 class="font-semibold">Categories</h2>
            <div class="mt-4 divide-y divide-stone-100">
                @forelse ($categories as $category)
                    <div class="flex items-center justify-between py-2">
                        <span>{{ $category->name }}</span>
                        <form method="POST" action="{{ route('admin.menus.categories.destroy', $category) }}">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm">
                                <i class="fas fa-trash fa-sm mr-1"></i> Delete
                            </button>
                        </form>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">No categories yet.</p>
                @endforelse
            </div>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.menus.store') }}" enctype="multipart/form-data" class="rounded-md border border-stone-200 bg-white p-5 shadow-sm">
        @csrf
        <h2 class="font-semibold">Add sub-menu / menu item</h2>
        <div class="mt-4 grid gap-4 sm:grid-cols-2">
            <select name="category_id" class="rounded-md border-stone-300" required>
                <option value="">Choose category</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
            <input name="name" class="rounded-md border-stone-300" placeholder="Menu name" required>
            <input type="number" step="0.01" min="0" name="price" class="rounded-md border-stone-300" placeholder="Price" required>
            <input type="file" name="image" class="rounded-md border border-stone-300 p-2 text-sm">
            <textarea name="description" rows="3" class="rounded-md border-stone-300 sm:col-span-2" placeholder="Description"></textarea>
            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="is_best_seller" value="1" class="rounded"> Set bestseller</label>
            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="is_active" value="1" class="rounded" checked> Show menu</label>
            <button class="btn btn-primary sm:col-span-2">
                <i class="fas fa-save fa-sm mr-1"></i> Save menu
            </button>
        </div>
    </form>
</div>

<div class="mt-6 rounded-md border border-stone-200 bg-white p-5 shadow-sm">
    <form class="mb-5 flex flex-wrap gap-3">
        <input name="search" value="{{ request('search') }}" class="rounded-md border-stone-300" placeholder="Search menu">
        <select name="category_id" class="rounded-md border-stone-300">
            <option value="">All categories</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        <button class="btn btn-primary">
            <i class="fas fa-filter fa-sm mr-1"></i> Filter
        </button>
    </form>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-stone-200 text-xs uppercase text-slate-500">
                <tr><th class="py-3">Menu</th><th>Category</th><th>Price</th><th>Status</th><th class="text-right">Actions</th></tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
                @foreach ($menus as $menu)
                    <tr>
                        <td class="py-3 font-medium">{{ $menu->name }}</td>
                        <td>{{ $menu->category?->name }}</td>
                        <td>Rp {{ number_format($menu->price, 0, ',', '.') }}</td>
                        <td><span class="rounded-full bg-stone-100 px-2 py-1 text-xs">{{ $menu->is_active ? 'Shown' : 'Hidden' }}{{ $menu->is_best_seller ? ' · Best' : '' }}</span></td>
                        <td class="py-3">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('admin.menus.edit', $menu) }}" class="btn btn-primary btn-sm">
                                    <i class="fas fa-edit fa-sm mr-1"></i> Edit
                                </a>
                                <form method="POST" action="{{ route('admin.menus.bestseller', $menu) }}">
                                    @csrf @method('PATCH')
                                    <button class="btn btn-primary btn-sm">
                                        <i class="fas fa-star fa-sm mr-1"></i> Best
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('admin.menus.toggle', $menu) }}">
                                    @csrf @method('PATCH')
                                    <button class="btn btn-primary btn-sm">
                                        <i class="fas fa-eye fa-sm mr-1"></i> {{ $menu->is_active ? 'Hide' : 'Show' }}
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('admin.menus.destroy', $menu) }}">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-danger btn-sm">
                                        <i class="fas fa-trash fa-sm mr-1"></i> Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-5">{{ $menus->links() }}</div>
</div>
@endsection
