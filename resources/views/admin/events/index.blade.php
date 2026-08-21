@extends('admin.layouts.app')

@section('title', 'Events - MalCafe Admin')
@section('page_title', 'Events')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Create event</h6></div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.events.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="form-row">
                <div class="form-group col-md-4">
                    <label>Event name</label>
                    <input name="title" class="form-control" required>
                </div>
                <div class="form-group col-md-3">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option value="coming_soon">Coming soon</option>
                        <option value="ongoing">Ongoing</option>
                        <option value="completed">Completed</option>
                    </select>
                </div>
                <div class="form-group col-md-3">
                    <label>Event date</label>
                    <input type="date" name="event_date" class="form-control">
                </div>
                <div class="form-group col-md-2">
                    <label class="d-block">Display</label>
                    <div class="custom-control custom-checkbox mt-2">
                        <input type="checkbox" name="is_active" value="1" checked class="custom-control-input" id="event_active">
                        <label class="custom-control-label" for="event_active">Active</label>
                    </div>
                </div>
            </div>
            <div class="form-group" data-upload-preview>
                <label>Poster</label>
                <input type="file" name="poster" accept="image/*" class="form-control-file">
                <small class="form-text text-muted">Max 2048KB</small>
                <button type="button" class="btn btn-sm btn-danger mt-2 d-none" data-upload-reset>X</button>
                <img class="img-thumbnail mt-2 d-none" style="max-width:120px;" data-upload-preview-image alt="Preview">
            </div>
            <div class="form-group">
                <label>External URL</label>
                <input type="url" name="event_url" class="form-control" placeholder="https://instagram.com/...">
                <small class="form-text text-muted">Optional Instagram or event promotion link.</small>
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" rows="4" class="form-control"></textarea>
            </div>
            <button class="btn btn-primary"><i class="fas fa-save fa-sm mr-1"></i> Save event</button>
        </form>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Event list</h6></div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover mb-0">
                <thead class="thead-light"><tr><th>Event</th><th>Date</th><th>Status</th><th>URL</th><th>Display</th><th class="text-right">Actions</th></tr></thead>
                <tbody>
                    @forelse ($events as $event)
                        <tr>
                            <td class="font-weight-bold text-gray-900">{{ $event->title }}</td>
                            <td>{{ $event->event_date?->format('d M Y') ?? '-' }}</td>
                            <td><span class="badge badge-info">{{ str_replace('_', ' ', $event->status) }}</span></td>
                            <td>@if($event->event_url)<a href="{{ $event->event_url }}" target="_blank">Open</a>@else - @endif</td>
                            <td><span class="badge {{ $event->is_active ? 'badge-success' : 'badge-secondary' }}">{{ $event->is_active ? 'Active' : 'Hidden' }}</span></td>
                            <td class="text-right">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('admin.events.edit', $event) }}" class="btn btn-primary">Edit</a>
                                    <form method="POST" action="{{ route('admin.events.destroy', $event) }}">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-danger">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">No events yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $events->links() }}</div>
    </div>
</div>
@endsection
