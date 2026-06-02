@extends('frontend.layouts.app')

@section('title', 'Partnership - '.($settings->cafe_name ?? 'MalCafe'))

@section('content')
<section class="mx-auto grid max-w-7xl gap-10 px-4 py-16 sm:px-6 lg:grid-cols-2 lg:px-8">
    <div>
        <p class="text-sm font-semibold uppercase tracking-wide text-amber-700">Investor / Partnership</p>
        <h1 class="mt-3 text-4xl font-semibold text-slate-950">Build with MalCafe.</h1>
        <p class="mt-5 leading-8 text-slate-600">MalCafe is positioned as a cafe, community venue, and event partner. Partnership opportunities include brand collaboration, community sponsorship, event packages, and outlet development.</p>
        <a href="{{ $whatsappLink }}" target="_blank" class="mt-8 inline-flex items-center gap-2 rounded-md bg-slate-900 px-5 py-3 text-sm font-semibold text-white">
            <i data-lucide="message-circle" class="h-4 w-4"></i>
            Contact owner
        </a>
    </div>
    <div class="grid gap-4">
        @foreach (['Recurring reservation and event demand', 'Community membership program', 'Menu and promo data controlled from admin', 'Scalable custom Laravel foundation'] as $highlight)
            <div class="rounded-md border border-stone-200 bg-white p-5 font-medium">{{ $highlight }}</div>
        @endforeach
    </div>
</section>
@endsection
