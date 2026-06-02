@extends('admin.layouts.app')

@section('title', 'Edit Menu - MalCafe Admin')
@section('page_title', 'Edit Menu')

@section('content')
<form method="POST" action="{{ route('admin.menus.update', $menu) }}" enctype="multipart/form-data" class="max-w-3xl rounded-md border border-stone-200 bg-white p-5 shadow-sm">
    @csrf @method('PUT')
    <div class="grid gap-4 sm:grid-cols-2">
        <select name="category_id" class="rounded-md border-stone-300" required>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected($menu->category_id === $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        <input name="name" value="{{ old('name', $menu->name) }}" class="rounded-md border-stone-300" required>
        <input type="number" step="0.01" min="0" name="price" value="{{ old('price', $menu->price) }}" class="rounded-md border-stone-300" required>
        <input type="file" name="image" class="rounded-md border border-stone-300 p-2 text-sm">
        <textarea name="description" rows="4" class="rounded-md border-stone-300 sm:col-span-2">{{ old('description', $menu->description) }}</textarea>
        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" name="is_best_seller" value="1" @checked($menu->is_best_seller)> Bestseller</label>
        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" name="is_active" value="1" @checked($menu->is_active)> Active</label>
        <button class="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white sm:col-span-2">Update menu</button>
    </div>
</form>
@endsection
