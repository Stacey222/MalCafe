@extends('admin.layouts.app')

@section('title', 'Careers - MalCafe Admin')
@section('page_title', 'Careers')

@section('content')
<form method="POST" action="{{ route('admin.careers.store') }}" class="rounded-md border border-stone-200 bg-white p-5 shadow-sm">
    @csrf
    <div class="grid gap-4 sm:grid-cols-2">
        <input name="title" class="rounded-md border-stone-300" placeholder="Position title" required>
        <input name="location" class="rounded-md border-stone-300" placeholder="Location">
        <input name="employment_type" class="rounded-md border-stone-300" placeholder="Employment type">
        <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" checked class="rounded"> Active</label>
        <textarea name="description" rows="3" class="rounded-md border-stone-300 sm:col-span-2" placeholder="Description" required></textarea>
        <textarea name="requirements" rows="3" class="rounded-md border-stone-300 sm:col-span-2" placeholder="Requirements"></textarea>
        <button class="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white sm:col-span-2">Save position</button>
    </div>
</form>

<div class="mt-6 grid gap-6 xl:grid-cols-2">
    <div class="rounded-md border border-stone-200 bg-white p-5 shadow-sm">
        <h2 class="font-semibold">Positions</h2>
        <div class="mt-4 divide-y divide-stone-100">
            @foreach ($careers as $career)
                <div class="flex items-center justify-between gap-4 py-3">
                    <div><p class="font-medium">{{ $career->title }}</p><p class="text-sm text-slate-500">{{ $career->location }} · {{ $career->employment_type }} · {{ $career->is_active ? 'Active' : 'Inactive' }}</p></div>
                    <div class="flex gap-2">
                        <a href="{{ route('admin.careers.edit', $career) }}" class="rounded-md border border-stone-200 px-3 py-1.5 text-sm">Edit</a>
                        <form method="POST" action="{{ route('admin.careers.destroy', $career) }}">@csrf @method('DELETE')<button class="rounded-md border border-red-200 px-3 py-1.5 text-sm text-red-600">Delete</button></form>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="mt-5">{{ $careers->links() }}</div>
    </div>

    <div class="rounded-md border border-stone-200 bg-white p-5 shadow-sm">
        <h2 class="font-semibold">Recent applications</h2>
        <div class="mt-4 divide-y divide-stone-100">
            @forelse ($applications as $application)
                <div class="py-3">
                    <p class="font-medium">{{ $application->name }} <span class="text-sm font-normal text-slate-500">{{ $application->career?->title }}</span></p>
                    <p class="text-sm text-slate-500">{{ $application->email }} · {{ $application->phone }}</p>
                    <form method="POST" action="{{ route('admin.career-applications.update', $application) }}" class="mt-2 flex gap-2">@csrf @method('PATCH')<select name="status" class="rounded-md border-stone-300 text-sm"><option>pending</option><option>reviewed</option><option>rejected</option><option>accepted</option></select><button class="rounded-md border border-stone-200 px-3 text-sm">Update</button></form>
                </div>
            @empty
                <p class="text-sm text-slate-500">No applications yet.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
