@extends('admin.layouts.app')

@section('title', 'Edit Promo - MalCafe Admin')
@section('page_title', 'Edit Promo')

@section('content')
<form method="POST" action="{{ route('admin.promos.update', $promo) }}" enctype="multipart/form-data" class="max-w-3xl rounded-md border border-stone-200 bg-white p-5 shadow-sm">
    @csrf @method('PUT')
    <div class="grid gap-4 sm:grid-cols-2">
        <input name="title" value="{{ old('title', $promo->title) }}" class="rounded-md border-stone-300" required>
        <input type="file" name="image" class="rounded-md border border-stone-300 p-2 text-sm">
        <input type="date" name="start_date" value="{{ old('start_date', $promo->start_date?->format('Y-m-d')) }}" class="rounded-md border-stone-300" required>
        <input type="date" name="end_date" value="{{ old('end_date', $promo->end_date?->format('Y-m-d')) }}" class="rounded-md border-stone-300" required>
        <textarea name="description" rows="3" class="rounded-md border-stone-300 sm:col-span-2">{{ old('description', $promo->description) }}</textarea>
        <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_popup" value="1" @checked($promo->is_popup)> Popup promo</label>
        <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" @checked($promo->is_active)> Active</label>
        <button class="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white sm:col-span-2">Update promo</button>
    </div>
</form>
@endsection
