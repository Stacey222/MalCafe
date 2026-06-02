@extends('frontend.layouts.app')

@section('title', 'Community - '.($settings->cafe_name ?? 'MalCafe'))

@section('content')
<section class="mx-auto grid max-w-7xl gap-10 px-4 py-14 sm:px-6 lg:grid-cols-[.9fr_1.1fr] lg:px-8">
    <div>
        <p class="text-sm font-semibold uppercase tracking-wide text-amber-700">Community</p>
        <h1 class="mt-3 text-4xl font-semibold text-slate-950">Register your community.</h1>
        <p class="mt-4 leading-7 text-slate-600">Minimum 25 members. Benefits include free room, discount, and event support.</p>
        @if (session('success'))
            <div class="mt-5 rounded-md border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">{{ session('success') }}</div>
        @endif
        <div class="mt-8 grid gap-3">
            @foreach (['Free room for selected gatherings', 'Member discount programs', 'Event support and promotion'] as $benefit)
                <div class="flex items-center gap-3 rounded-md bg-white p-4"><i data-lucide="check" class="h-4 w-4 text-emerald-600"></i>{{ $benefit }}</div>
            @endforeach
        </div>
    </div>
    <form method="POST" action="{{ route('community.store') }}" class="grid gap-4 rounded-md border border-stone-200 bg-white p-6 shadow-sm">
        @csrf
        <input name="community_name" value="{{ old('community_name') }}" class="rounded-md border-stone-300" placeholder="Community name" required>
        <input name="leader_name" value="{{ old('leader_name') }}" class="rounded-md border-stone-300" placeholder="Leader name" required>
        <input type="number" min="25" name="total_members" value="{{ old('total_members', 25) }}" class="rounded-md border-stone-300" placeholder="Total members" required>
        <textarea name="description" rows="4" class="rounded-md border-stone-300" placeholder="Community description">{{ old('description') }}</textarea>
        <button class="rounded-md bg-slate-900 px-4 py-3 text-sm font-semibold text-white">Submit registration</button>
    </form>
</section>

<section class="bg-white">
    <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <h2 class="text-2xl font-semibold">Approved communities</h2>
        <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($communities as $community)
                <div class="rounded-md border border-stone-200 p-5">
                    <p class="font-semibold">{{ $community->community_name }}</p>
                    <p class="mt-2 text-sm text-slate-600">{{ $community->leader_name }} · {{ $community->total_members }} members</p>
                    <p class="mt-3 text-sm leading-6 text-slate-600">{{ $community->description }}</p>
                </div>
            @empty
                <p class="text-sm text-slate-500">Approved communities will appear here.</p>
            @endforelse
        </div>
    </div>
</section>
@endsection
