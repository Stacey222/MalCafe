@extends('admin.layouts.app')

@section('title', 'Website Settings - MalCafe Admin')
@section('page_title', 'Website Setting')

@section('content')
<form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="max-w-4xl rounded-md border border-stone-200 bg-white p-5 shadow-sm">
    @csrf @method('PUT')
    <div class="grid gap-4 sm:grid-cols-2">
        <input name="cafe_name" value="{{ old('cafe_name', $settings->cafe_name) }}" class="rounded-md border-stone-300" placeholder="Cafe name" required>
        <input type="file" name="logo" class="rounded-md border border-stone-300 p-2 text-sm">
        <input name="whatsapp" value="{{ old('whatsapp', $settings->whatsapp) }}" class="rounded-md border-stone-300" placeholder="WhatsApp">
        <input name="instagram" value="{{ old('instagram', $settings->instagram) }}" class="rounded-md border-stone-300" placeholder="Instagram">
        <input name="opening_hours" value="{{ old('opening_hours', $settings->opening_hours) }}" class="rounded-md border-stone-300 sm:col-span-2" placeholder="Opening hours">
        <textarea name="address" rows="3" class="rounded-md border-stone-300 sm:col-span-2" placeholder="Address">{{ old('address', $settings->address) }}</textarea>
        <textarea name="maps_embed" rows="5" class="rounded-md border-stone-300 sm:col-span-2" placeholder="Google Maps embed iframe">{{ old('maps_embed', $settings->maps_embed) }}</textarea>
        <button class="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white sm:col-span-2">Save settings</button>
    </div>
</form>
@endsection
