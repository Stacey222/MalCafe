<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Services\WhatsAppMessageService;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function index(Request $request, WhatsAppMessageService $whatsApp)
    {
        $reservations = Reservation::query()
            ->when($request->query('date'), fn ($query, $date) => $query->whereDate('reservation_date', $date))
            ->when($request->query('status'), fn ($query, $status) => $query->where('status', $status))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $reservations->getCollection()->each(function (Reservation $reservation) use ($whatsApp) {
            $reservation->whatsapp_link = $whatsApp->confirmationLink($reservation);
        });

        return view('admin.reservations.index', compact('reservations'));
    }

    public function approve(Reservation $reservation)
    {
        if (! $reservation->reservation_code) {
            $reservation->reservation_code = 'MCF-'.now()->format('Ymd').'-'.str_pad((string) $reservation->id, 4, '0', STR_PAD_LEFT);
        }

        $reservation->status = 'approved';
        $reservation->save();

        return back()->with('success', 'Reservation approved.');
    }

    public function cancel(Reservation $reservation)
    {
        $reservation->update(['status' => 'cancelled']);

        return back()->with('success', 'Reservation cancelled.');
    }

    public function complete(Reservation $reservation)
    {
        $reservation->update(['status' => 'completed']);

        return back()->with('success', 'Reservation completed.');
    }
}
