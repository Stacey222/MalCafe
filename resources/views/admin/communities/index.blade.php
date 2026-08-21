@extends('admin.layouts.app')

@section('title', 'Communities - MalCafe Admin')
@section('page_title', 'Community Membership')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3 d-sm-flex align-items-center justify-content-between">
        <h6 class="m-0 font-weight-bold text-primary">Community registrations</h6>
        <span class="badge badge-info">Minimum 10 members</span>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover mb-0">
                <thead class="thead-light">
                    <tr>
                        <th>Community name</th>
                        <th>Description</th>
                        <th>Leader</th>
                        <th>WhatsApp</th>
                        <th>Members</th>
                        <th>Status</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($communities as $community)
                        <tr>
                            <td class="font-weight-bold text-gray-900">{{ $community->community_name }}</td>
                            <td class="text-muted">{{ $community->description ?: '-' }}</td>
                            <td>{{ $community->leader_name }}</td>
                            <td>{{ $community->leader_whatsapp ?: '-' }}</td>
                            <td><span class="badge {{ $community->total_members >= 10 ? 'badge-success' : 'badge-danger' }}">{{ $community->total_members }}</span></td>
                            <td><span class="badge badge-{{ ['pending' => 'warning', 'approved' => 'primary', 'rejected' => 'danger'][$community->status] ?? 'secondary' }} text-capitalize">{{ $community->status }}</span></td>
                            <td class="text-right">
                                <div class="btn-group btn-group-sm">
                                    <form method="POST" action="{{ route('admin.communities.approve', $community) }}">
                                        @csrf @method('PATCH')
                                        <button class="btn btn-primary">Approve</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.communities.reject', $community) }}">
                                        @csrf @method('PATCH')
                                        <button class="btn btn-danger">Reject</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">No community registrations.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $communities->links() }}</div>
    </div>
</div>
@endsection
