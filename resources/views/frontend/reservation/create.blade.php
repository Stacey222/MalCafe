@extends('frontend.layouts.app')

@section('title', 'Reservation - '.($settings->cafe_name ?? 'MalCafe'))

@section('content')
<section class="malcafe-reservation-hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-5 sb-mb-30">
                <span class="sb-suptitle sb-mb-20">Reservation</span>
                <h1 class="sb-mb-30">Book your favorite table at MalCafe.</h1>
                <p class="sb-text sb-text-lg sb-mb-30">Choose your date, time, guest count, seating area, and notes. Capacity is {{ $capacity }} guests per time slot and seating area.</p>

                @if (session('reservation_created'))
                    <div class="alert alert-success">
                        Reservation created with status pending.
                        @if (session('whatsapp_link'))
                            <a href="{{ session('whatsapp_link') }}" target="_blank" class="font-weight-bold">Contact WhatsApp</a>
                        @endif
                    </div>
                @endif

                @if (session('availability'))
                    <div class="alert {{ session('availability.available') ? 'alert-success' : 'alert-danger' }}">
                        {{ session('availability.available') ? 'Slot available.' : 'Slot is full.' }} Remaining seats: {{ session('availability.remaining') }}.
                    </div>
                @endif
            </div>

            <div class="col-lg-7">
                <div class="malcafe-reservation-card">
                    <div class="row">
                        <div class="col-lg-6 sb-mb-30">
                            <h3 class="sb-mb-20">Check availability</h3>
                            <form method="POST" action="{{ route('reservation.check') }}">
                                @csrf
                                <div class="form-group">
                                    <label>Date</label>
                                    <input type="date" name="reservation_date" value="{{ old('reservation_date') }}" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label>Time</label>
                                    <input type="time" name="reservation_time" value="{{ old('reservation_time') }}" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label>Guest count</label>
                                    <input type="number" min="1" name="guest_count" value="{{ old('guest_count', 2) }}" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label>Seating area</label>
                                    <select name="seating_area" class="form-control" required>
                                        <option value="indoor" @selected(old('seating_area') === 'indoor')>Indoor</option>
                                        <option value="outdoor" @selected(old('seating_area') === 'outdoor')>Outdoor</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Notes</label>
                                    <textarea name="notes" rows="4" class="form-control" placeholder="Special requests, birthday celebration, etc.">{{ old('notes') }}</textarea>
                                </div>
                                <button class="sb-btn btn-submit" type="submit">
                                    <span class="btn-submit__text">Check Availability</span>
                                    <span class="btn-submit__icon">
                                        <img src="{{ asset('assets/frontend/img/ui/icons/submit.svg') }}" alt="" aria-hidden="true">
                                    </span>
                                </button>
                            </form>
                        </div>

                        <div class="col-lg-6 sb-mb-30">
                            <h3 class="sb-mb-20">Complete booking</h3>
                            <form method="POST" action="{{ route('reservation.store') }}">
                                @csrf
                                <input type="hidden" name="reservation_date" value="{{ old('reservation_date') }}">
                                <input type="hidden" name="reservation_time" value="{{ old('reservation_time') }}">
                                <input type="hidden" name="guest_count" value="{{ old('guest_count') }}">
                                <input type="hidden" name="seating_area" value="{{ old('seating_area') }}">
                                <input type="hidden" name="notes" value="{{ old('notes') }}">

                                <div class="form-group">
                                    <label>Name</label>
                                    <input name="name" value="{{ old('name') }}" class="form-control" placeholder="Your name" required>
                                </div>
                                <div class="form-group">
                                    <label>WhatsApp Number</label>
                                    <input name="phone" value="{{ old('phone') }}" class="form-control" placeholder="WhatsApp number" required>
                                </div>
                                <p class="sb-text sb-text-sm sb-mb-30">After submitting, please wait for admin confirmation through WhatsApp.</p>
                                <button class="sb-btn btn-submit" type="submit">
                                    <span class="btn-submit__text">Create Booking</span>
                                    <span class="btn-submit__icon">
                                        <img src="{{ asset('assets/frontend/img/ui/icons/submit.svg') }}" alt="" aria-hidden="true">
                                    </span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
