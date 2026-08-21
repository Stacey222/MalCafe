@extends('admin.layouts.app')

@section('title', 'Website Settings - MalCafe Admin')
@section('page_title', 'Website Setting')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Website settings</h6>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
            @csrf @method('PUT')

            <div class="form-group">
                <label>Store name</label>
                <input name="cafe_name" value="{{ old('cafe_name', $settings->cafe_name) }}" class="form-control" required>
                <small class="form-text text-muted">Enter cafe name.</small>
            </div>

            <div class="form-group" data-upload-preview>
                <label>Upload logo</label>
                <input type="file" name="logo" accept="image/*" class="form-control-file">
                <small class="form-text text-muted">Upload logo (max 2048KB).</small>
                <button type="button" class="btn btn-sm btn-danger mt-2 d-none" data-upload-reset>X</button>
                <img class="img-thumbnail mt-2 d-none" style="max-width:120px;" data-upload-preview-image alt="Preview">
                @if ($settings->logo)
                    <div class="mt-2"><img src="{{ \Illuminate\Support\Facades\Storage::url($settings->logo) }}" class="img-thumbnail" style="max-width:120px;" alt="Current logo"></div>
                @endif
            </div>

            <div class="form-group">
                <label>WhatsApp number</label>
                <input name="whatsapp" value="{{ old('whatsapp', $settings->whatsapp) }}" class="form-control">
                <small class="form-text text-muted">Enter WhatsApp number.</small>
            </div>

            <div class="form-group">
                <label>Instagram</label>
                <input name="instagram" value="{{ old('instagram', $settings->instagram) }}" class="form-control">
                <small class="form-text text-muted">Enter Instagram profile URL or username.</small>
            </div>

            <div class="form-group">
                <label>Opening hours</label>
                <input name="opening_hours" value="{{ old('opening_hours', $settings->opening_hours) }}" class="form-control">
                <small class="form-text text-muted">Example: Daily, 08:00 - 22:00.</small>
            </div>

            <div class="form-group">
                <label>Address</label>
                <textarea name="address" rows="3" class="form-control">{{ old('address', $settings->address) }}</textarea>
                <small class="form-text text-muted">Enter cafe address.</small>
            </div>

            <div class="form-group">
                <label>Google Maps embed</label>
                <textarea name="maps_embed" rows="5" class="form-control">{{ old('maps_embed', $settings->maps_embed) }}</textarea>
                <small class="form-text text-muted">Paste Google Maps iframe embed code.</small>
            </div>

            <button class="btn btn-primary"><i class="fas fa-save fa-sm mr-1"></i> Save settings</button>
        </form>
    </div>
</div>
@endsection
