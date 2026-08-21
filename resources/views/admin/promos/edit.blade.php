@extends('admin.layouts.app')

@section('title', 'Edit Promo - MalCafe Admin')
@section('page_title', 'Edit Promo')

@section('content')
<div class="card shadow mb-4"><div class="card-body">
    <form method="POST" action="{{ route('admin.promos.update', $promo) }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="form-row">
            <div class="form-group col-md-6"><label>Promo title</label><input name="title" value="{{ old('title', $promo->title) }}" class="form-control" required></div>
            <div class="form-group col-md-3"><label>Start date</label><input type="date" name="start_date" value="{{ old('start_date', $promo->start_date?->format('Y-m-d')) }}" class="form-control" required></div>
            <div class="form-group col-md-3"><label>End date</label><input type="date" name="end_date" value="{{ old('end_date', $promo->end_date?->format('Y-m-d')) }}" class="form-control" required></div>
        </div>
        <div class="form-group" data-upload-preview>
            <label>Replace image</label><input type="file" name="image" accept="image/*" class="form-control-file">
            <small class="form-text text-muted">Max 2048KB</small>
            <button type="button" class="btn btn-sm btn-danger mt-2 d-none" data-upload-reset>X</button>
            <img class="img-thumbnail mt-2 d-none" style="max-width:120px;" data-upload-preview-image alt="Preview">
        </div>
        <div class="form-group"><label>Description</label><textarea name="description" rows="4" class="form-control">{{ old('description', $promo->description) }}</textarea></div>
        <div class="form-row">
            <div class="form-group col-md-3"><div class="custom-control custom-checkbox"><input type="checkbox" name="is_popup" value="1" class="custom-control-input" id="edit_popup" @checked($promo->is_popup)><label class="custom-control-label" for="edit_popup">Popup promo</label></div></div>
            <div class="form-group col-md-3"><div class="custom-control custom-checkbox"><input type="checkbox" name="is_active" value="1" class="custom-control-input" id="edit_promo_active" @checked($promo->is_active)><label class="custom-control-label" for="edit_promo_active">Active</label></div></div>
        </div>
        <button class="btn btn-primary">Update promo</button>
        <a href="{{ route('admin.promos.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div></div>
@endsection
