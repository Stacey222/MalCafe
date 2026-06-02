@extends('frontend.layouts.app')

@section('title', 'Gallery - '.($settings->cafe_name ?? 'MalCafe'))

@section('content')
<section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
    <h1 class="text-4xl font-semibold text-slate-950">Gallery</h1>
    <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($galleries as $gallery)
            <figure class="overflow-hidden rounded-md border border-stone-200 bg-white">
                <img src="{{ \Illuminate\Support\Facades\Storage::url($gallery->image) }}" alt="{{ $gallery->caption }}" class="aspect-square w-full object-cover">
                <figcaption class="p-4 text-sm text-slate-600">{{ $gallery->caption ?: $gallery->category }}</figcaption>
            </figure>
        @empty
            <p class="text-sm text-slate-500">No gallery images yet.</p>
        @endforelse
    </div>
    <div class="mt-8">{{ $galleries->links() }}</div>
</section>
@endsection
