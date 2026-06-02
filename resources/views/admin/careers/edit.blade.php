@extends('admin.layouts.app')

@section('title', 'Edit Career - MalCafe Admin')
@section('page_title', 'Edit Career')

@section('content')
<form method="POST" action="{{ route('admin.careers.update', $career) }}" class="max-w-3xl rounded-md border border-stone-200 bg-white p-5 shadow-sm">
    @csrf @method('PUT')
    <div class="grid gap-4 sm:grid-cols-2">
        <input name="title" value="{{ old('title', $career->title) }}" class="rounded-md border-stone-300" required>
        <input name="location" value="{{ old('location', $career->location) }}" class="rounded-md border-stone-300">
        <input name="employment_type" value="{{ old('employment_type', $career->employment_type) }}" class="rounded-md border-stone-300">
        <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" @checked($career->is_active)> Active</label>
        <textarea name="description" rows="4" class="rounded-md border-stone-300 sm:col-span-2" required>{{ old('description', $career->description) }}</textarea>
        <textarea name="requirements" rows="4" class="rounded-md border-stone-300 sm:col-span-2">{{ old('requirements', $career->requirements) }}</textarea>
        <button class="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white sm:col-span-2">Update position</button>
    </div>
</form>
@endsection
