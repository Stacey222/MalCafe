@extends('admin.layouts.app')

@section('title', 'Partnership - MalCafe Admin')
@section('page_title', 'Partnership')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Partnership Management</h1>
    <a href="{{ route('admin.partnerships.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus fa-sm mr-1"></i> Add partnership</a>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Published partnerships</h6></div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover mb-0">
                <thead class="thead-light"><tr><th>Partner</th><th>Type</th><th>Status</th><th>Featured</th><th>Sort</th><th class="text-right">Actions</th></tr></thead>
                <tbody>
                    @forelse ($partnerships as $partnership)
                        <tr>
                            <td class="font-weight-bold text-gray-900">{{ $partnership->partner_name }}</td>
                            <td><span class="badge badge-info">{{ $partnership->partner_type }}</span></td>
                            <td><span class="badge {{ $partnership->status === 'active' ? 'badge-success' : 'badge-secondary' }}">{{ ucfirst($partnership->status) }}</span></td>
                            <td>{!! $partnership->is_featured ? '<span class="badge badge-warning">Main</span>' : '-' !!}</td>
                            <td>{{ $partnership->sort_order }}</td>
                            <td class="text-right">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('admin.partnerships.edit', $partnership) }}" class="btn btn-primary">Edit</a>
                                    <form method="POST" action="{{ route('admin.partnerships.destroy', $partnership) }}">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-danger">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">No partnerships yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $partnerships->links() }}</div>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Incoming collaboration proposals</h6></div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover mb-0">
                <thead class="thead-light"><tr><th>Sender</th><th>Organization</th><th>Contact</th><th>Type</th><th>Proposal</th><th>Status</th><th>Date</th><th class="text-right">Actions</th></tr></thead>
                <tbody>
                    @forelse ($inquiries as $inquiry)
                        <tr>
                            <td>{{ $inquiry->full_name }}</td>
                            <td>{{ $inquiry->organization_name }}</td>
                            <td><div>{{ $inquiry->email }}</div><div class="small text-muted">{{ $inquiry->whatsapp }}</div></td>
                            <td>{{ $inquiry->partnership_type }}</td>
                            <td>
                                <strong>{{ $inquiry->proposal_title }}</strong>
                                <p class="small text-muted mb-1">{{ \Illuminate\Support\Str::limit($inquiry->description, 90) }}</p>
                                @if ($inquiry->proposal_file)
                                    <a href="{{ \Illuminate\Support\Facades\Storage::url($inquiry->proposal_file) }}" target="_blank" class="btn btn-sm btn-info">Open file</a>
                                @endif
                            </td>
                            <td><span class="badge badge-{{ ['pending'=>'warning','reviewed'=>'info','accepted'=>'success','rejected'=>'danger'][$inquiry->status] ?? 'secondary' }}">{{ ucfirst($inquiry->status) }}</span></td>
                            <td>{{ $inquiry->created_at->format('d M Y') }}</td>
                            <td class="text-right">
                                <form method="POST" action="{{ route('admin.partnership-inquiries.update', $inquiry) }}" class="form-inline justify-content-end mb-2">
                                    @csrf @method('PATCH')
                                    <select name="status" class="form-control form-control-sm mr-2">
                                        @foreach (['pending','reviewed','accepted','rejected'] as $status)
                                            <option value="{{ $status }}" @selected($inquiry->status === $status)>{{ ucfirst($status) }}</option>
                                        @endforeach
                                    </select>
                                    <button class="btn btn-primary btn-sm">Save</button>
                                </form>
                                <form method="POST" action="{{ route('admin.partnership-inquiries.destroy', $inquiry) }}">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-danger btn-sm">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted py-4">No proposals yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $inquiries->links() }}</div>
    </div>
</div>
@endsection
