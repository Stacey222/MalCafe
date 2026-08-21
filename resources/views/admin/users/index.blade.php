@extends('admin.layouts.app')

@section('title', 'Users - MalCafe Admin')
@section('page_title', 'Users & Roles')

@section('content')
<div class="row">
    <div class="col-xl-4 mb-4">
        <div class="card shadow h-100">
            <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Roles</h6></div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.roles.store') }}" class="mb-4">
                    @csrf
                    <div class="form-group">
                        <label>Role name</label>
                        <input name="name" class="form-control" required>
                    </div>
                    <button class="btn btn-primary"><i class="fas fa-plus fa-sm mr-1"></i> Add role</button>
                </form>

                @foreach ($roles as $role)
                    <div class="d-flex align-items-center justify-content-between border-bottom py-2">
                        <span class="font-weight-bold text-gray-900">{{ $role->name }}</span>
                        <form method="POST" action="{{ route('admin.roles.destroy', $role) }}">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="col-xl-8 mb-4">
        <div class="card shadow h-100">
            <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Users</h6></div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover mb-0">
                        <thead class="thead-light"><tr><th>User</th><th>Current role</th><th class="text-right">Assign</th></tr></thead>
                        <tbody>
                            @forelse ($users as $user)
                                <tr>
                                    <td>
                                        <div class="font-weight-bold text-gray-900">{{ $user->name }}</div>
                                        <div class="small text-muted">{{ $user->email }}</div>
                                    </td>
                                    <td>{{ $user->role?->name ?? '-' }}</td>
                                    <td>
                                        <form method="POST" action="{{ route('admin.users.assign-role', $user) }}" class="form-inline justify-content-end">
                                            @csrf @method('PATCH')
                                            <select name="role_id" class="form-control form-control-sm mr-2">
                                                <option value="">No role</option>
                                                @foreach($roles as $role)
                                                    <option value="{{ $role->id }}" @selected($user->role_id === $role->id)>{{ $role->name }}</option>
                                                @endforeach
                                            </select>
                                            <button class="btn btn-primary btn-sm">Save</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-muted py-4">No users found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">{{ $users->links() }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
