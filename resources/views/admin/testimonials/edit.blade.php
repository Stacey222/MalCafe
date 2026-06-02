@extends('admin.layouts.app')

@section('title', 'Edit Testimonial - MalCafe Admin')
@section('page_title', 'Edit Testimonial')

@section('content')
<form method="POST" action="{{ route('admin.testimonials.update', $testimonial) }}" enctype="multipart/form-data" class="max-w-3xl rounded-md border border-stone-200 bg-white p-5 shadow-sm">
    @csrf @method('PUT')
    <div class="grid gap-4 sm:grid-cols-2">
        <input name="customer_name" value="{{ old('customer_name', $testimonial->customer_name) }}" class="rounded-md border-stone-300" required>
        <input type="number" min="1" max="5" name="rating" value="{{ old('rating', $testimonial->rating) }}" class="rounded-md border-stone-300" required>
        <input type="file" name="avatar" class="rounded-md border border-stone-300 p-2 text-sm sm:col-span-2">
        <textarea name="review" rows="4" class="rounded-md border-stone-300 sm:col-span-2" required>{{ old('review', $testimonial->review) }}</textarea>
        <button class="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white sm:col-span-2">Update testimonial</button>
    </div>
</form>
@endsection
