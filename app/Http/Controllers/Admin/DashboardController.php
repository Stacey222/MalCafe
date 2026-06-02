<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Community;
use App\Models\Menu;
use App\Models\Promo;
use App\Models\Reservation;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard.index', [
            'totalReservationsToday' => Reservation::whereDate('reservation_date', Carbon::today())->count(),
            'pendingReservations' => Reservation::where('status', 'pending')->count(),
            'approvedReservations' => Reservation::where('status', 'approved')->count(),
            'activeMenus' => Menu::where('is_active', true)->count(),
            'activePromos' => Promo::where('is_active', true)->count(),
            'communityRegistrations' => Community::count(),
            'latestReservations' => Reservation::latest()->take(6)->get(),
            'latestCommunities' => Community::latest()->take(6)->get(),
        ]);
    }

    public function __invoke()
    {
        return $this->index();
    }
}
