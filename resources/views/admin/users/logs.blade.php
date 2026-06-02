@extends('admin.layouts.app')

@section('title', 'Logs - MalCafe Admin')
@section('page_title', 'Logs')

@section('content')
<div class="rounded-md border border-stone-200 bg-white p-5 shadow-sm">
    <div class="divide-y divide-stone-100">
        @forelse ($logs as $log)
            <div class="py-3"><p class="font-medium">{{ $log->action }}</p><p class="text-sm text-slate-500">{{ $log->description }} · {{ $log->user?->name ?? 'System' }} · {{ $log->created_at?->diffForHumans() }}</p></div>
        @empty
            <p class="text-sm text-slate-500">No logs yet.</p>
        @endforelse
    </div>
    <div class="mt-5">{{ $logs->links() }}</div>
</div>
@endsection
