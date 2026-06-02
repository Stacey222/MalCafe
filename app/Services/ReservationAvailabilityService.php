<?php

namespace App\Services;

use App\Models\Reservation;
use Illuminate\Support\Carbon;

class ReservationAvailabilityService
{
    public function capacity(): int
    {
        return (int) config('services.malcafe.slot_capacity', env('MALCAFE_SLOT_CAPACITY', 25));
    }

    public function bookedGuests(string $date, string $time, string $seatingArea, ?int $excludeReservationId = null): int
    {
        return (int) Reservation::query()
            ->when($excludeReservationId, fn ($query) => $query->whereKeyNot($excludeReservationId))
            ->whereDate('reservation_date', Carbon::parse($date)->toDateString())
            ->where('reservation_time', $time)
            ->where('seating_area', $seatingArea)
            ->whereIn('status', ['pending', 'approved'])
            ->sum('guest_count');
    }

    public function remaining(string $date, string $time, string $seatingArea, ?int $excludeReservationId = null): int
    {
        return max(0, $this->capacity() - $this->bookedGuests($date, $time, $seatingArea, $excludeReservationId));
    }

    public function isAvailable(string $date, string $time, string $seatingArea, int $guestCount, ?int $excludeReservationId = null): bool
    {
        return $guestCount <= $this->remaining($date, $time, $seatingArea, $excludeReservationId);
    }
}
