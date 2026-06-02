@extends('admin.layouts.app')

@section('title', 'Gallery - MalCafe Admin')
@section('page_title', 'Gallery')

@section('content')
<form method="POST" action="{{ route('admin.galleries.store') }}" enctype="multipart/form-data" class="rounded-md border border-stone-200 bg-white p-5 shadow-sm">
    @csrf
    <div class="grid gap-4 sm:grid-cols-3">
        <input name="category" class="rounded-md border-stone-300" placeholder="Category">
        <input type="file" name="image" class="rounded-md border border-stone-300 p-2 text-sm" required>
        <input name="caption" class="rounded-md border-stone-300" placeholder="Caption">
        <button class="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white sm:col-span-3">Upload image</button>
    </div>
</form>
<div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
    @foreach ($galleries as $gallery)
        <figure class="overflow-hidden rounded-md border border-stone-200 bg-white shadow-sm">
            <img src="{{ \Illuminate\Support\Facades\Storage::url($gallery->image) }}" class="aspect-square w-full object-cover" alt="{{ $gallery->caption }}">
            <figcaption class="p-4">
                <p class="text-sm font-medium">{{ $gallery->caption ?: $gallery->category }}</p>
                <form method="POST" action="{{ route('admin.galleries.destroy', $gallery) }}" class="mt-3">@csrf @method('DELETE')<button class="text-sm font-semibold text-red-600">Delete</button></form>
            </figcaption>
        </figure>
    @endforeach
</div>
<div class="mt-5">{{ $galleries->links() }}</div>
@endsection
