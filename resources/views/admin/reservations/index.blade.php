@extends('admin.layouts.app')

@section('title', 'Reservations - MalCafe Admin')
@section('page_title', 'Reservations')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Reservations</h1>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <form class="form-row align-items-end">
            <div class="form-group col-md-3 mb-md-0">
                <label class="small font-weight-bold text-primary" for="date">Date</label>
                <input id="date" type="date" name="date" value="{{ request('date') }}" class="form-control">
            </div>
            <div class="form-group col-md-3 mb-md-0">
                <label class="small font-weight-bold text-primary" for="status">Status</label>
                <select id="status" name="status" class="form-control">
                    <option value="">All status</option>
                    @foreach (['pending','approved','cancelled','completed'] as $status)
                        <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group col-md-2 mb-md-0">
                <button class="btn btn-primary btn-block">
                    <i class="fas fa-filter fa-sm mr-1"></i> Filter
                </button>
            </div>
        </form>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover mb-0" width="100%" cellspacing="0">
                <thead class="thead-light">
                    <tr>
                        <th>Guest name</th>
                        <th>WhatsApp</th>
                        <th>Guest count</th>
                        <th>Notes</th>
                        <th>Date</th>
                        <th>Area</th>
                        <th>Code</th>
                        <th>Status</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reservations as $reservation)
                        @php
                            $statusClass = [
                                'pending' => 'badge-warning',
                                'approved' => 'badge-primary',
                                'cancelled' => 'badge-danger',
                                'completed' => 'badge-success',
                            ][$reservation->status] ?? 'badge-secondary';
                        @endphp
                        <tr>
                            <td class="font-weight-bold text-gray-900">{{ $reservation->name }}</td>
                            <td>{{ $reservation->phone }}</td>
                            <td><span class="badge badge-info">{{ $reservation->guest_count }} guests</span></td>
                            <td class="text-muted">{{ $reservation->notes ?: '-' }}</td>
                            <td>
                                <span class="badge badge-light border text-gray-800">{{ $reservation->reservation_date?->format('d M Y') }}</span>
                                <div class="small text-primary mt-1">{{ $reservation->reservation_time }}</div>
                            </td>
                            <td><span class="badge badge-secondary text-capitalize">{{ $reservation->seating_area }}</span></td>
                            <td>{{ $reservation->reservation_code ?? '-' }}</td>
                            <td><span class="badge {{ $statusClass }} text-capitalize">{{ $reservation->status }}</span></td>
                            <td class="text-right">
                                <div class="btn-toolbar justify-content-end" role="toolbar">
                                    <div class="btn-group btn-group-sm mb-2 mr-2" role="group">
                                        <a href="{{ $reservation->whatsapp_link }}" target="_blank" class="btn btn-success">
                                            <i class="fab fa-whatsapp mr-1"></i> WA
                                        </a>
                                    </div>
                                    <div class="btn-group btn-group-sm mb-2" role="group">
                                        <form method="POST" action="{{ route('admin.reservations.approve', $reservation) }}">
                                            @csrf @method('PATCH')
                                            <button class="btn btn-primary">Approve</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.reservations.cancel', $reservation) }}">
                                            @csrf @method('PATCH')
                                            <button class="btn btn-danger">Cancel</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.reservations.complete', $reservation) }}">
                                            @csrf @method('PATCH')
                                            <button class="btn btn-warning">Complete</button>
                                        </form>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">No reservations found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $reservations->links() }}</div>
    </div>
</div>
@endsection
