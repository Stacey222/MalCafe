@extends('admin.layouts.app')

@section('title', 'VIP Members - MalCafe Admin')
@section('page_title', 'VIP Members')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Add VIP member</h6></div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.vip-members.store') }}">
            @csrf
            <div class="form-row">
                <div class="form-group col-md-4"><label>Name</label><input name="name" class="form-control" required></div>
                <div class="form-group col-md-4"><label>WhatsApp</label><input name="whatsapp" class="form-control" required></div>
                <div class="form-group col-md-2"><label>Points</label><input type="number" min="0" name="points" value="0" class="form-control"></div>
                <div class="form-group col-md-2 d-flex align-items-end"><button class="btn btn-primary btn-block">Save member</button></div>
            </div>
        </form>
        <p class="small text-muted mb-0">Points rule: every Rp 10.000 purchase = 1 point. Tiers: Sobat Mal 0-199, Teman Mal 200-499, Mal Mates 500+.</p>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover mb-0">
                <thead class="thead-light"><tr><th>Name</th><th>WhatsApp</th><th>Points</th><th>Tier</th><th class="text-right">Actions</th></tr></thead>
                <tbody>
                    @forelse ($members as $member)
                        <tr>
                            <td class="font-weight-bold text-gray-900">{{ $member->name }}</td>
                            <td>{{ $member->whatsapp ?: $member->phone }}</td>
                            <td>{{ $member->points ?? 0 }}</td>
                            <td><span class="badge badge-warning">{{ $member->tier }}</span></td>
                            <td class="text-right">
                                <form method="POST" action="{{ route('admin.vip-members.update', $member) }}" class="form-inline justify-content-end mb-2">
                                    @csrf @method('PUT')
                                    <input type="hidden" name="name" value="{{ $member->name }}">
                                    <input type="hidden" name="whatsapp" value="{{ $member->whatsapp ?: $member->phone }}">
                                    <input type="number" min="0" name="points" value="{{ $member->points ?? 0 }}" class="form-control form-control-sm mr-2" style="width: 90px;" required>
                                    <button class="btn btn-primary btn-sm">Update points</button>
                                </form>
                                <form method="POST" action="{{ route('admin.vip-members.destroy', $member) }}">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-danger btn-sm">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">No VIP members yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $members->links() }}</div>
    </div>
</div>
@endsection
