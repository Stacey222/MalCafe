<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreReservationRequest;
use App\Models\Reservation;
use App\Models\WebsiteSetting;
use App\Services\ReservationAvailabilityService;
use App\Services\WhatsAppMessageService;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function create(ReservationAvailabilityService $availability)
    {
        return view('frontend.reservation.create', [
            'settings' => WebsiteSetting::current(),
            'capacity' => $availability->capacity(),
        ]);
    }

    public function check(Request $request, ReservationAvailabilityService $availability)
    {
        $validated = $request->validate([
            'reservation_date' => ['required', 'date', 'after_or_equal:today'],
            'reservation_time' => ['required', 'date_format:H:i'],
            'guest_count' => ['required', 'integer', 'min:1'],
            'seating_area' => ['required', 'in:indoor,outdoor'],
        ]);

        $remaining = $availability->remaining(
            $validated['reservation_date'],
            $validated['reservation_time'],
            $validated['seating_area']
        );

        return back()->withInput()->with('availability', [
            'available' => (int) $validated['guest_count'] <= $remaining,
            'remaining' => $remaining,
        ]);
    }

    public function store(StoreReservationRequest $request, WhatsAppMessageService $whatsApp)
    {
        $reservation = Reservation::create($request->validated() + ['status' => 'pending']);

        return redirect()
            ->route('reservation.create')
            ->with('reservation_created', $reservation->reservation_code ?: 'Pending admin approval')
            ->with('whatsapp_link', $whatsApp->ownerLink("Halo MalCafe, saya sudah membuat reservasi atas nama {$reservation->name}. Mohon konfirmasi."));
    }
}
