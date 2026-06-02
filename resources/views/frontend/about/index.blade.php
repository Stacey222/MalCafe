@extends('frontend.layouts.app')

@section('title', 'About - '.($settings->cafe_name ?? 'MalCafe'))

@section('content')
<section class="mx-auto grid max-w-7xl gap-10 px-4 py-16 sm:px-6 lg:grid-cols-2 lg:px-8">
    <div>
        <p class="text-sm font-semibold uppercase tracking-wide text-amber-700">About us</p>
        <h1 class="mt-3 text-4xl font-semibold text-slate-950">{{ $settings->cafe_name ?? 'MalCafe' }} grew from a daily coffee ritual.</h1>
        <p class="mt-5 leading-8 text-slate-600">MalCafe is built as a friendly neighborhood space where coffee, meals, and community programs work together. Our baristas focus on consistent brews, warm service, and a table experience that feels easy to return to.</p>
    </div>
    <img src="{{ asset('images/malcafe/about-interior.jpg') }}" alt="Cafe interior" class="h-full min-h-80 rounded-md object-cover">
</section>

<section class="bg-white">
    <div class="mx-auto grid max-w-7xl gap-6 px-4 py-16 sm:px-6 md:grid-cols-2 lg:px-8">
        @foreach ([
            ['Barista story', 'Every drink is prepared with a simple promise: balanced flavor, clean workflow, and genuine attention at the counter.'],
            ['Achievements', 'Trusted for community meetings, small events, daily work sessions, and casual celebrations.'],
            ['Vision', 'To become the most welcoming cafe hub for coffee, food, collaboration, and local communities.'],
            ['Mission', 'Serve reliable menus, support communities, and keep reservation and event operations transparent.'],
        ] as $item)
            <div class="rounded-md border border-stone-200 p-6">
                <h2 class="text-xl font-semibold">{{ $item[0] }}</h2>
                <p class="mt-3 text-sm leading-6 text-slate-600">{{ $item[1] }}</p>
            </div>
        @endforeach
    </div>
</section>
@endsection
