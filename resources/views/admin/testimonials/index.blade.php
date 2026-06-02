@extends('admin.layouts.app')

@section('title', 'Testimonials - MalCafe Admin')
@section('page_title', 'Testimonials')

@section('content')
<form method="POST" action="{{ route('admin.testimonials.store') }}" enctype="multipart/form-data" class="rounded-md border border-stone-200 bg-white p-5 shadow-sm">
    @csrf
    <div class="grid gap-4 sm:grid-cols-2">
        <input name="customer_name" class="rounded-md border-stone-300" placeholder="Customer name" required>
        <input type="number" min="1" max="5" name="rating" value="5" class="rounded-md border-stone-300" required>
        <input type="file" name="avatar" class="rounded-md border border-stone-300 p-2 text-sm sm:col-span-2">
        <textarea name="review" rows="3" class="rounded-md border-stone-300 sm:col-span-2" placeholder="Review" required></textarea>
        <button class="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white sm:col-span-2">Save testimonial</button>
    </div>
</form>
<div class="mt-6 rounded-md border border-stone-200 bg-white p-5 shadow-sm">
    <div class="divide-y divide-stone-100">
        @foreach ($testimonials as $testimonial)
            <div class="flex items-center justify-between gap-4 py-3">
                <div><p class="font-medium">{{ $testimonial->customer_name }} · {{ $testimonial->rating }}/5</p><p class="text-sm text-slate-600">{{ $testimonial->review }}</p></div>
                <div class="flex gap-2">
                    <a href="{{ route('admin.testimonials.edit', $testimonial) }}" class="rounded-md border border-stone-200 px-3 py-1.5 text-sm">Edit</a>
                    <form method="POST" action="{{ route('admin.testimonials.destroy', $testimonial) }}">@csrf @method('DELETE')<button class="rounded-md border border-red-200 px-3 py-1.5 text-sm text-red-600">Delete</button></form>
                </div>
            </div>
        @endforeach
    </div>
    <div class="mt-5">{{ $testimonials->links() }}</div>
</div>
@endsection
