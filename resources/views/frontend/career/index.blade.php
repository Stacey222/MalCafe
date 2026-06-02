@extends('frontend.layouts.app')

@section('title', 'Career - '.($settings->cafe_name ?? 'MalCafe'))

@section('content')
<section class="mx-auto grid max-w-7xl gap-10 px-4 py-14 sm:px-6 lg:grid-cols-[1fr_.9fr] lg:px-8">
    <div>
        <h1 class="text-4xl font-semibold text-slate-950">Careers</h1>
        <div class="mt-8 grid gap-4">
            @forelse ($careers as $career)
                <article class="rounded-md border border-stone-200 bg-white p-5">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <h2 class="text-xl font-semibold">{{ $career->title }}</h2>
                            <p class="mt-1 text-sm text-slate-500">{{ $career->location }} · {{ $career->employment_type }}</p>
                        </div>
                    </div>
                    <p class="mt-4 text-sm leading-6 text-slate-600">{{ $career->description }}</p>
                    @if ($career->requirements)
                        <p class="mt-3 text-sm leading-6 text-slate-600">{{ $career->requirements }}</p>
                    @endif
                </article>
            @empty
                <p class="text-sm text-slate-500">No open roles right now.</p>
            @endforelse
        </div>
    </div>
    <form method="POST" action="{{ route('career.apply') }}" enctype="multipart/form-data" class="h-fit rounded-md border border-stone-200 bg-white p-6 shadow-sm">
        @csrf
        @if (session('success')) <div class="mb-4 rounded-md bg-emerald-50 p-3 text-sm text-emerald-800">{{ session('success') }}</div> @endif
        <div class="grid gap-4">
            <select name="career_id" class="rounded-md border-stone-300">
                <option value="">General application</option>
                @foreach ($careers as $career)
                    <option value="{{ $career->id }}">{{ $career->title }}</option>
                @endforeach
            </select>
            <input name="name" class="rounded-md border-stone-300" placeholder="Name" required>
            <input type="email" name="email" class="rounded-md border-stone-300" placeholder="Email" required>
            <input name="phone" class="rounded-md border-stone-300" placeholder="Phone" required>
            <textarea name="message" rows="4" class="rounded-md border-stone-300" placeholder="Message"></textarea>
            <input type="file" name="cv_path" class="rounded-md border border-stone-300 p-2 text-sm">
            <button class="rounded-md bg-slate-900 px-4 py-3 text-sm font-semibold text-white">Apply</button>
        </div>
    </form>
</section>
@endsection
