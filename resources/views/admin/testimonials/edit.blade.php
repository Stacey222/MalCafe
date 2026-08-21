@extends('admin.layouts.app')

@section('title', 'Edit Testimonial - MalCafe Admin')
@section('page_title', 'Edit Testimonial')

@section('content')
<div class="card shadow mb-4"><div class="card-body">
    <form method="POST" action="{{ route('admin.testimonials.update', $testimonial) }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="form-row">
            <div class="form-group col-md-6"><label>Name</label><input name="customer_name" value="{{ old('customer_name', $testimonial->customer_name) }}" class="form-control" required></div>
            <div class="form-group col-md-2"><label>Rating</label><input type="number" min="1" max="5" name="rating" value="{{ old('rating', $testimonial->rating) }}" class="form-control" required></div>
            <div class="form-group col-md-4"><label class="d-block">Privacy</label><div class="custom-control custom-checkbox mt-2"><input type="checkbox" name="is_anonymous" value="1" class="custom-control-input" id="edit_anonymous" @checked($testimonial->is_anonymous)><label class="custom-control-label" for="edit_anonymous">Anonymous</label></div></div>
        </div>
        <div class="form-group" data-upload-preview>
            <label>Replace optional photo</label><input type="file" name="avatar" accept="image/*" class="form-control-file">
            <small class="form-text text-muted">Max 2048KB</small>
            <button type="button" class="btn btn-sm btn-danger mt-2 d-none" data-upload-reset>X</button>
            <img class="img-thumbnail mt-2 d-none" style="max-width:120px;" data-upload-preview-image alt="Preview">
        </div>
        <div class="form-group"><label>Feedback</label><textarea name="review" rows="4" class="form-control" required>{{ old('review', $testimonial->review) }}</textarea></div>
        <button class="btn btn-primary">Update testimonial</button>
        <a href="{{ route('admin.testimonials.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div></div>
@endsection
