@extends('admin.layouts.app')

@section('title', 'Promo - MalCafe Admin')
@section('page_title', 'Promo')

@section('content')
<form method="POST" action="{{ route('admin.promos.store') }}" enctype="multipart/form-data" class="rounded-md border border-stone-200 bg-white p-5 shadow-sm">
    @csrf
    <div class="grid gap-4 sm:grid-cols-2">
        <input name="title" class="rounded-md border-stone-300" placeholder="Promo title" required>
        <input type="file" name="image" class="rounded-md border border-stone-300 p-2 text-sm">
        <input type="date" name="start_date" class="rounded-md border-stone-300" required>
        <input type="date" name="end_date" class="rounded-md border-stone-300" required>
        <textarea name="description" rows="3" class="rounded-md border-stone-300 sm:col-span-2" placeholder="Description"></textarea>
        <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_popup" value="1" class="rounded"> Popup promo</label>
        <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" class="rounded" checked> Active</label>
        <button class="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white sm:col-span-2">Save promo</button>
    </div>
</form>

<div class="mt-6 rounded-md border border-stone-200 bg-white p-5 shadow-sm">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-stone-200 text-xs uppercase text-slate-500"><tr><th class="py-3">Title</th><th>Dates</th><th>Flags</th><th class="text-right">Actions</th></tr></thead>
            <tbody class="divide-y divide-stone-100">
                @foreach ($promos as $promo)
                    <tr>
                        <td class="py-3 font-medium">{{ $promo->title }}</td>
                        <td>{{ $promo->start_date?->format('d M Y') }} - {{ $promo->end_date?->format('d M Y') }}</td>
                        <td>{{ $promo->is_active ? 'Active' : 'Inactive' }}{{ $promo->is_popup ? ' · Popup' : '' }}</td>
                        <td class="flex justify-end gap-2 py-3">
                            <a href="{{ route('admin.promos.edit', $promo) }}" class="rounded-md border border-stone-200 px-3 py-1.5">Edit</a>
                            <form method="POST" action="{{ route('admin.promos.destroy', $promo) }}">@csrf @method('DELETE')<button class="rounded-md border border-red-200 px-3 py-1.5 text-red-600">Delete</button></form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-5">{{ $promos->links() }}</div>
</div>
@endsection
