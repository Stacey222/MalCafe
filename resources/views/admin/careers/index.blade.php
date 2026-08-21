@extends('admin.layouts.app')

@section('title', 'Careers - MalCafe Admin')
@section('page_title', 'Careers')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Add position</h6>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.careers.store') }}">
            @csrf
            <div class="form-row">
                <div class="form-group col-md-4">
                    <label>Position title</label>
                    <select name="title" class="form-control" required>
                        @foreach (['barista', 'chef', 'waiters', 'general manager', 'cashier', 'store head'] as $title)
                            <option value="{{ $title }}">{{ ucfirst($title) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-4">
                    <label>Department</label>
                    <input name="department" class="form-control" placeholder="Operations">
                </div>
                <div class="form-group col-md-4">
                    <label>Location</label>
                    <input name="location" class="form-control" placeholder="MalCafe main outlet">
                </div>
                <div class="form-group col-md-4">
                    <label>Employment type</label>
                    <input name="employment_type" class="form-control" placeholder="Full-time">
                </div>
                <div class="form-group col-md-4">
                    <label>Work type</label>
                    <input name="work_type" class="form-control" placeholder="On-site">
                </div>
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" rows="3" class="form-control" required></textarea>
            </div>
            <div class="form-group">
                <label>Requirements</label>
                <textarea name="requirements" rows="3" class="form-control"></textarea>
            </div>
            <div class="d-flex align-items-center justify-content-between">
                <div class="custom-control custom-checkbox">
                    <input type="checkbox" name="is_active" value="1" checked class="custom-control-input" id="career_active">
                    <label class="custom-control-label" for="career_active">Available on landing page</label>
                </div>
                <button class="btn btn-primary"><i class="fas fa-save fa-sm mr-1"></i> Save position</button>
            </div>
        </form>
    </div>
</div>

<div class="row">
    <div class="col-xl-7 mb-4">
        <div class="card shadow h-100">
            <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Positions</h6></div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover mb-0">
                        <thead class="thead-light"><tr><th>Title</th><th>Department</th><th>Location</th><th>Type</th><th>Work</th><th>Status</th><th class="text-right">Actions</th></tr></thead>
                        <tbody>
                            @forelse ($careers as $career)
                                <tr>
                                    <td class="font-weight-bold text-gray-900">{{ ucfirst($career->title) }}</td>
                                    <td>{{ $career->department ?: 'Operations' }}</td>
                                    <td>{{ $career->location ?: '-' }}</td>
                                    <td>{{ $career->employment_type ?: '-' }}</td>
                                    <td>{{ $career->work_type ?: '-' }}</td>
                                    <td><span class="badge {{ $career->is_active ? 'badge-success' : 'badge-secondary' }}">{{ $career->is_active ? 'Available' : 'Hidden' }}</span></td>
                                    <td class="text-right">
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('admin.careers.edit', $career) }}" class="btn btn-primary">Edit</a>
                                            <form method="POST" action="{{ route('admin.careers.destroy', $career) }}">
                                                @csrf @method('DELETE')
                                                <button class="btn btn-danger">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="text-center text-muted py-4">No positions yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">{{ $careers->links() }}</div>
            </div>
        </div>
    </div>

    <div class="col-xl-5 mb-4">
        <div class="card shadow h-100">
            <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Recent applications</h6></div>
            <div class="card-body">
                @forelse ($applications as $application)
                    <div class="border-bottom pb-3 mb-3">
                        <div class="font-weight-bold text-gray-900">{{ $application->name }}</div>
                        <div class="small text-muted">{{ $application->career?->title ?? 'General application' }} | {{ $application->email }} | {{ $application->phone }}</div>
                        <div class="mt-2">
                            @if ($application->photo_path)
                                <a href="{{ \Illuminate\Support\Facades\Storage::url($application->photo_path) }}" target="_blank" class="btn btn-sm btn-info">3x4 photo</a>
                            @endif
                            @if ($application->cv_path)
                                <a href="{{ \Illuminate\Support\Facades\Storage::url($application->cv_path) }}" target="_blank" class="btn btn-sm btn-secondary">CV</a>
                            @endif
                        </div>
                        <form method="POST" action="{{ route('admin.career-applications.update', $application) }}" class="form-inline mt-2">
                            @csrf @method('PATCH')
                            <select name="status" class="form-control form-control-sm mr-2">
                                @foreach (['pending','reviewed','rejected','accepted'] as $status)
                                    <option value="{{ $status }}" @selected($application->status === $status)>{{ ucfirst($status) }}</option>
                                @endforeach
                            </select>
                            <button class="btn btn-sm btn-primary">Update</button>
                        </form>
                    </div>
                @empty
                    <p class="text-muted mb-0">No applications yet.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
