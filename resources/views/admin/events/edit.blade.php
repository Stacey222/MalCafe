@extends('admin.layouts.app')

@section('title', 'Edit Event - MalCafe Admin')
@section('page_title', 'Edit Event')

@section('content')
<div class="card shadow mb-4">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.events.update', $event) }}" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="form-row">
                <div class="form-group col-md-5"><label>Event name</label><input name="title" value="{{ old('title', $event->title) }}" class="form-control" required></div>
                <div class="form-group col-md-3"><label>Status</label><select name="status" class="form-control">@foreach(['coming_soon','ongoing','completed'] as $status)<option value="{{ $status }}" @selected(old('status', $event->status) === $status)>{{ str_replace('_', ' ', ucfirst($status)) }}</option>@endforeach</select></div>
                <div class="form-group col-md-4"><label>Event date</label><input type="date" name="event_date" value="{{ old('event_date', $event->event_date?->format('Y-m-d')) }}" class="form-control"></div>
            </div>
            <div class="form-group"><label>External URL</label><input type="url" name="event_url" value="{{ old('event_url', $event->event_url) }}" class="form-control" placeholder="https://instagram.com/..."></div>
            <div class="form-group" data-upload-preview>
                <label>Replace poster</label>
                <input type="file" name="poster" accept="image/*" class="form-control-file">
                <small class="form-text text-muted">Max 2048KB</small>
                <button type="button" class="btn btn-sm btn-danger mt-2 d-none" data-upload-reset>X</button>
                <img class="img-thumbnail mt-2 d-none" style="max-width:120px;" data-upload-preview-image alt="Preview">
            </div>
            <div class="form-group"><label>Description</label><textarea name="description" rows="4" class="form-control">{{ old('description', $event->description) }}</textarea></div>
            <div class="custom-control custom-checkbox mb-3"><input type="checkbox" name="is_active" value="1" class="custom-control-input" id="event_active" @checked(old('is_active', $event->is_active))><label class="custom-control-label" for="event_active">Active</label></div>
            <button class="btn btn-primary">Update event</button>
            <a href="{{ route('admin.events.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection
