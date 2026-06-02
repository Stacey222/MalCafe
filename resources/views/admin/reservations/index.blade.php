@extends('admin.layouts.app')

@section('title', 'Reservations - MalCafe Admin')
@section('page_title', 'Reservations')

@section('content')
<div class="rounded-md border border-stone-200 bg-white p-5 shadow-sm">
    <form class="mb-5 flex flex-wrap gap-3">
        <input type="date" name="date" value="{{ request('date') }}" class="rounded-md border-stone-300">
        <select name="status" class="rounded-md border-stone-300">
            <option value="">All status</option>
            @foreach (['pending','approved','cancelled','completed'] as $status)
                <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
            @endforeach
        </select>
        <button class="rounded-md border border-stone-200 px-4 py-2 text-sm font-semibold">Filter</button>
    </form>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-stone-200 text-xs uppercase text-slate-500">
                <tr><th class="py-3">Guest</th><th>Date</th><th>Area</th><th>Code</th><th>Status</th><th class="text-right">Actions</th></tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
                @foreach ($reservations as $reservation)
                    <tr>
                        <td class="py-3"><p class="font-medium">{{ $reservation->name }}</p><p class="text-slate-500">{{ $reservation->phone }} · {{ $reservation->guest_count }} guests</p><p class="text-slate-500">{{ $reservation->notes }}</p></td>
                        <td>{{ $reservation->reservation_date?->format('d M Y') }}<br>{{ $reservation->reservation_time }}</td>
                        <td class="capitalize">{{ $reservation->seating_area }}</td>
                        <td>{{ $reservation->reservation_code ?? '-' }}</td>
                        <td><span class="rounded-full bg-stone-100 px-2 py-1 text-xs capitalize">{{ $reservation->status }}</span></td>
                        <td>
                            <div class="flex flex-wrap justify-end gap-2">
                                <a href="{{ $reservation->whatsapp_link }}" target="_blank" class="rounded-md border border-emerald-200 px-3 py-1.5 text-emerald-700">WA</a>
                                <form method="POST" action="{{ route('admin.reservations.approve', $reservation) }}">@csrf @method('PATCH')<button class="rounded-md border border-stone-200 px-3 py-1.5">Approve</button></form>
                                <form method="POST" action="{{ route('admin.reservations.cancel', $reservation) }}">@csrf @method('PATCH')<button class="rounded-md border border-stone-200 px-3 py-1.5">Cancel</button></form>
                                <form method="POST" action="{{ route('admin.reservations.complete', $reservation) }}">@csrf @method('PATCH')<button class="rounded-md border border-stone-200 px-3 py-1.5">Complete</button></form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-5">{{ $reservations->links() }}</div>
</div>
@endsection
