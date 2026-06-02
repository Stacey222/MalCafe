@extends('frontend.layouts.app')

@section('title', 'Reservation - '.($settings->cafe_name ?? 'MalCafe'))

@section('content')
<section class="malcafe-reservation-page">
    <div>
        <p class="text-sm font-semibold uppercase tracking-wide text-amber-700">Reservation</p>
        <h1 class="relative z-10 mt-3 text-4xl font-semibold text-slate-950">Book indoor or outdoor seating.</h1>
        <p class="mt-4 leading-7 text-slate-600">Capacity is {{ $capacity }} guests per time slot and seating area. Pending and approved bookings count against capacity.</p>
        <img src="{{ asset('images/malcafe/reservation.png') }}" alt="Reservation" class="mt-8 max-h-80 rounded-md object-contain">
        @if (session('reservation_created'))
            <div class="mt-6 rounded-md border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">
                Reservation created with status pending.
                @if (session('whatsapp_link'))
                    <a href="{{ session('whatsapp_link') }}" target="_blank" class="ml-2 font-semibold underline">Contact WhatsApp</a>
                @endif
            </div>
        @endif
        @if (session('availability'))
            <div class="mt-6 rounded-md border border-stone-200 bg-white p-4 text-sm">
                {{ session('availability.available') ? 'Slot available.' : 'Slot is full.' }} Remaining seats: {{ session('availability.remaining') }}.
            </div>
        @endif
    </div>

    <form method="POST" action="{{ route('reservation.check') }}"
        class="mx-auto max-w-5xl rounded-[40px] bg-white p-10 shadow-xl">

        @csrf

        <!-- Header -->
        <div class="mb-12 text-center">
            <div class="mb-4 flex justify-center">
                <div class="flex h-20 w-20 items-center justify-center rounded-full bg-amber-100">
                    <i data-lucide="calendar-days" class="h-10 w-10 text-amber-500"></i>
                </div>
            </div>

            <h2 class="text-5xl font-extrabold text-slate-900">
                Book Your Table
            </h2>

            <p class="mt-3 text-xl text-slate-500">
                Reserve your favorite spot at MalCafe
            </p>
        </div>

        <!-- Form Content -->
        <div class="space-y-8">

            <!-- Date -->
            <div class="grid items-center gap-6 md:grid-cols-[250px_1fr]">
                <label class="text-4xl font-bold text-slate-900">
                    Date:
                </label>

                <input type="date"
                    name="reservation_date"
                    value="{{ old('reservation_date') }}"
                    class="h-16 rounded-full border-0 bg-amber-400 px-8 text-xl text-center shadow-md focus:ring-4 focus:ring-amber-200"
                    required>
            </div>

            <!-- Time -->
            <div class="grid items-center gap-6 md:grid-cols-[250px_1fr]">
                <label class="text-4xl font-bold text-slate-900">
                    Time:
                </label>

                <input type="time"
                    name="reservation_time"
                    value="{{ old('reservation_time') }}"
                    class="h-16 rounded-full border-0 bg-amber-400 px-8 text-xl text-center shadow-md focus:ring-4 focus:ring-amber-200"
                    required>
            </div>

            <!-- Guest -->
            <div class="grid items-center gap-6 md:grid-cols-[250px_1fr]">
                <label class="text-4xl font-bold text-slate-900">
                    Guest:
                </label>

                <input type="number"
                    min="1"
                    name="guest_count"
                    value="{{ old('guest_count', 2) }}"
                    class="h-16 w-60 rounded-full border-0 bg-amber-400 px-8 text-center text-xl shadow-md focus:ring-4 focus:ring-amber-200"
                    required>
            </div>

            <!-- Seating -->
            <div class="grid items-center gap-6 md:grid-cols-[250px_1fr]">
                <label class="text-4xl font-bold text-slate-900">
                    Seating Area:
                </label>

                <select name="seating_area"
                        class="h-16 max-w-md rounded-full border-0 bg-amber-400 px-8 text-2xl font-bold shadow-md focus:ring-4 focus:ring-amber-200"
                        required>

                    <option value="indoor">Indoor</option>
                    <option value="outdoor">Outdoor</option>

                </select>
            </div>

            <!-- Notes -->
            <div class="grid items-start gap-6 md:grid-cols-[250px_1fr]">

                <div></div>

                <textarea
                    name="notes"
                    rows="6"
                    placeholder="Special Requests, Birthday Celebration, etc."
                    class="w-full max-w-xl rounded-3xl border-0 bg-amber-400 p-6 text-center text-lg shadow-md focus:ring-4 focus:ring-amber-200">{{ old('notes') }}</textarea>

            </div>

        </div>

        <!-- Button -->
        <div class="mt-10 flex justify-center">
            <button type="submit" class="malcafe-booking-button">
                Check Availability
            </button>
        </div>

    </form>

    <form 
        method="POST" 
        action="{{ route('reservation.store') }}" 
        class="mt-8 rounded-[28px] border border-slate-100 bg-white p-6 shadow-xl"
    >
        @csrf

        <input type="hidden" name="reservation_date" value="{{ old('reservation_date') }}">
        <input type="hidden" name="reservation_time" value="{{ old('reservation_time') }}">
        <input type="hidden" name="guest_count" value="{{ old('guest_count') }}">
        <input type="hidden" name="seating_area" value="{{ old('seating_area') }}">
        <input type="hidden" name="notes" value="{{ old('notes') }}">

        <div class="mb-5 text-center">
            <h3 class="text-2xl font-extrabold text-slate-900">
                Complete Your Booking
            </h3>
            <p class="mt-1 text-sm text-slate-500">
                Enter your contact details so we can confirm your reservation.
            </p>
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div class="flex flex-col gap-2">
                <label for="booking_name" class="text-sm font-bold text-slate-900">
                    Name
                </label>

                <input 
                    id="booking_name"
                    name="name" 
                    value="{{ old('name') }}" 
                    placeholder="Your name" 
                    required
                    class="h-14 rounded-2xl border border-slate-200 bg-slate-50 px-5 text-base font-semibold text-slate-900 outline-none transition focus:border-[#F5C332] focus:bg-white focus:ring-4 focus:ring-[#F5C332]/25"
                >
            </div>

            <div class="flex flex-col gap-2">
                <label for="booking_phone" class="text-sm font-bold text-slate-900">
                    WhatsApp Number
                </label>

                <input 
                    id="booking_phone"
                    name="phone" 
                    value="{{ old('phone') }}" 
                    placeholder="WhatsApp number" 
                    required
                    class="h-14 rounded-2xl border border-slate-200 bg-slate-50 px-5 text-base font-semibold text-slate-900 outline-none transition focus:border-[#F5C332] focus:bg-white focus:ring-4 focus:ring-[#F5C332]/25"
                >
            </div>
        </div>

        <div class="mt-7 flex justify-center">
            <button 
                type="submit"
                class="inline-flex h-[58px] w-full items-center justify-center gap-2 rounded-full bg-[#F5C332] px-8 text-base font-extrabold text-[#050505] shadow-[0_10px_24px_rgba(245,195,50,0.34)] transition hover:-translate-y-0.5 hover:bg-[#e6b526] hover:shadow-[0_14px_30px_rgba(245,195,50,0.44)] sm:w-[276px]"
            >
                <i data-lucide="calendar-plus" class="h-5 w-5"></i>
                Create Booking
            </button>
        </div>
    </form>
    </div>
</section>
@endsection
