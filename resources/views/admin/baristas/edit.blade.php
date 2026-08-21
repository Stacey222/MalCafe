@extends('admin.layouts.app')

@section('title', 'Edit Barista - MalCafe Admin')
@section('page_title', 'Edit Barista')

@section('content')
<div class="card shadow mb-4">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.baristas.update', $barista) }}" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="row">
                <div class="col-md-3 mb-4">
                    <img src="{{ $barista->photoUrl() }}" alt="{{ $barista->name }}" class="img-thumbnail" style="height: 260px; width: 170px; object-fit: cover;">
                    <p class="small text-muted mt-2">Current photo</p>
                </div>
                <div class="col-md-9">
                    <div class="form-row">
                        <div class="form-group col-md-4"><label>Name</label><input name="name" value="{{ old('name', $barista->name) }}" class="form-control" required></div>
                        <div class="form-group col-md-4"><label>Position</label><input name="position" value="{{ old('position', $barista->position) }}" class="form-control" required></div>
                        <div class="form-group col-md-4"><label>Instagram</label><input name="instagram" value="{{ old('instagram', $barista->instagram) }}" class="form-control"></div>
                    </div>
                    <div class="form-group" data-upload-preview>
                        <label>Replace photo 9:16</label>
                        <input type="file" name="photo" accept="image/*" class="form-control-file">
                        <small class="form-text text-muted">Max 2048KB. Use a portrait photo with a 9:16 ratio.</small>
                        <button type="button" class="btn btn-sm btn-danger mt-2 d-none" data-upload-reset>X</button>
                        <img class="img-thumbnail mt-2 d-none" style="max-width:120px;" data-upload-preview-image alt="Preview">
                    </div>
                    <button class="btn btn-primary">Update barista</button>
                    <a href="{{ route('admin.baristas.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
