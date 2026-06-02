@extends('admin.layouts.app')

@section('title', $title.' - MalCafe Admin')
@section('page_title', $title)

@section('content')
<div class="rounded-md border border-stone-200 bg-white p-5 shadow-sm">
    <p class="mb-5 text-sm text-slate-500">Minimal storage-backed overview. CRUD can be expanded here when the workflow is defined.</p>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-stone-200 text-xs uppercase text-slate-500"><tr>@foreach($columns as $column)<th class="py-3">{{ str_replace('_', ' ', $column) }}</th>@endforeach</tr></thead>
            <tbody class="divide-y divide-stone-100">
                @forelse ($items as $item)
                    <tr>@foreach($columns as $column)<td class="py-3">{{ is_bool($item->{$column}) ? ($item->{$column} ? 'Yes' : 'No') : $item->{$column} }}</td>@endforeach</tr>
                @empty
                    <tr><td class="py-5 text-slate-500" colspan="{{ count($columns) }}">No records yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-5">{{ $items->links() }}</div>
</div>
@endsection
