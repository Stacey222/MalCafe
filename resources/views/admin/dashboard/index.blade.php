@extends('admin.layouts.app')

@section('title', 'Dashboard - MalCafe Admin')

@section('content')
@php
    $activePromoProgress = min(100, ($activePromos ?? 0) * 10);
    $communityProgress = min(100, ($communityRegistrations ?? 0) * 5);
    $approvedReservationProgress = min(100, ($approvedReservations ?? 0) * 5);
@endphp

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Dashboard MalCafe</h1>
    <a href="{{ route('admin.reservations.index') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
        <i class="fas fa-calendar-check fa-sm text-white-50"></i> View Reservations
    </a>
</div>

<div class="row">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Reservations Today</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalReservationsToday }}</div>
                    </div>
                    <div class="col-auto"><i class="fas fa-calendar fa-2x text-gray-300"></i></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Pending Reservations</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $pendingReservations }}</div>
                    </div>
                    <div class="col-auto"><i class="fas fa-clock fa-2x text-gray-300"></i></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Approved Reservations</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $approvedReservations }}</div>
                    </div>
                    <div class="col-auto"><i class="fas fa-check-circle fa-2x text-gray-300"></i></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Active Menu Items</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $activeMenus }}</div>
                    </div>
                    <div class="col-auto"><i class="fas fa-utensils fa-2x text-gray-300"></i></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-xl-8 col-lg-7">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Reservation Overview</h6>
            </div>
            <div class="card-body">
                <div class="chart-area">
                    <canvas 
                        id="malcafeReservationChart"
                        data-today="{{ $totalReservationsToday ?? 0 }}"
                        data-pending="{{ $pendingReservations ?? 0 }}"
                        data-approved="{{ $approvedReservations ?? 0 }}"
                        data-menus="{{ $activeMenus ?? 0 }}">
                    </canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-lg-5">
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Marketing Summary</h6>
        </div>

        <div class="card-body">
            <h4 class="small font-weight-bold">
                Active Promos
                <span class="float-right">{{ $activePromos ?? 0 }}</span>
            </h4>
            <div class="progress mb-4">
                <div
                    class="progress-bar bg-success js-progress-width"
                    role="progressbar"
                    data-width="{{ $activePromoProgress }}"
                    aria-valuenow="{{ $activePromoProgress }}"
                    aria-valuemin="0"
                    aria-valuemax="100"></div>
            </div>

            <h4 class="small font-weight-bold">
                Community Registrations
                <span class="float-right">{{ $communityRegistrations ?? 0 }}</span>
            </h4>
            <div class="progress mb-4">
                <div
                    class="progress-bar bg-info js-progress-width"
                    role="progressbar"
                    data-width="{{ $communityProgress }}"
                    aria-valuenow="{{ $communityProgress }}"
                    aria-valuemin="0"
                    aria-valuemax="100"></div>
            </div>

            <h4 class="small font-weight-bold">
                Approved Reservations
                <span class="float-right">{{ $approvedReservations ?? 0 }}</span>
            </h4>
            <div class="progress">
                <div
                    class="progress-bar bg-primary js-progress-width"
                    role="progressbar"
                    data-width="{{ $approvedReservationProgress }}"
                    aria-valuenow="{{ $approvedReservationProgress }}"
                    aria-valuemin="0"
                    aria-valuemax="100"></div>
            </div>
        </div>
    </div>
</div>
</div>

<div class="row">
    <div class="col-lg-7 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Latest Reservations</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered mb-0" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Date</th>
                                <th>Guests</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($latestReservations as $reservation)
                                <tr>
                                    <td>{{ $reservation->name }}</td>
                                    <td>{{ $reservation->reservation_date?->format('d M Y') }} {{ $reservation->reservation_time }}</td>
                                    <td>{{ $reservation->guest_count }} / {{ ucfirst($reservation->seating_area) }}</td>
                                    <td><span class="badge badge-{{ $reservation->status === 'approved' ? 'success' : ($reservation->status === 'pending' ? 'warning' : 'secondary') }}">{{ ucfirst($reservation->status) }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted">No reservations yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-5 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Latest Community Registrations</h6>
            </div>
            <div class="card-body">
                @forelse ($latestCommunities as $community)
                    <div class="mb-3">
                        <div class="font-weight-bold text-gray-800">{{ $community->community_name }}</div>
                        <div class="small text-gray-600">{{ $community->leader_name }} · {{ $community->total_members }} members</div>
                        <span class="badge badge-{{ $community->status === 'approved' ? 'success' : ($community->status === 'pending' ? 'warning' : 'secondary') }}">{{ ucfirst($community->status) }}</span>
                    </div>
                @empty
                    <p class="text-muted mb-0">No community registrations yet.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('.js-progress-width').forEach(function (bar) {
        bar.style.width = (bar.dataset.width || 0) + '%';
    });

    if (window.Chart) {
        var ctx = document.getElementById('malcafeReservationChart');

        if (ctx) {
            var chartData = [
                Number(ctx.dataset.today || 0),
                Number(ctx.dataset.pending || 0),
                Number(ctx.dataset.approved || 0),
                Number(ctx.dataset.menus || 0)
            ];

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['Today', 'Pending', 'Approved', 'Menus'],
                    datasets: [{
                        label: 'MalCafe',
                        lineTension: 0.3,
                        backgroundColor: 'rgba(78, 115, 223, 0.05)',
                        borderColor: 'rgba(78, 115, 223, 1)',
                        pointRadius: 3,
                        pointBackgroundColor: 'rgba(78, 115, 223, 1)',
                        pointBorderColor: 'rgba(78, 115, 223, 1)',
                        data: chartData
                    }]
                },
                options: {
                    maintainAspectRatio: false,
                    scales: {
                        yAxes: [{
                            ticks: {
                                beginAtZero: true,
                                precision: 0
                            }
                        }]
                    },
                    legend: {
                        display: false
                    }
                }
            });
        }
    }
</script>
@endpush
