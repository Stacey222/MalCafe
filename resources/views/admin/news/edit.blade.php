@extends('admin.layouts.app')

@section('title', 'Edit News - MalCafe Admin')
@section('page_title', 'Edit News')

@section('content')
<div class="card shadow mb-4">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.news.update', $news) }}" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="form-row">
                <div class="form-group col-md-6"><label>Title</label><input name="title" value="{{ old('title', $news->title) }}" class="form-control" required></div>
                <div class="form-group col-md-6"><label>Caption</label><input name="caption" value="{{ old('caption', $news->caption) }}" class="form-control"></div>
            </div>
            <div class="form-group" data-upload-preview>
                <label>Replace featured image</label>
                <input type="file" name="featured_image" accept="image/*" class="form-control-file">
                <small class="form-text text-muted">Max 2048KB</small>
                <button type="button" class="btn btn-sm btn-danger mt-2 d-none" data-upload-reset>X</button>
                <img class="img-thumbnail mt-2 d-none" style="max-width:120px;" data-upload-preview-image alt="Preview">
            </div>
            <div class="form-group"><label>Description</label><textarea name="description" rows="6" class="form-control" required>{{ old('description', $news->description ?: $news->content) }}</textarea></div>
            <div class="form-group" data-upload-preview>
                <label>Add more images</label>
                <input type="file" name="images[]" accept="image/*" multiple class="form-control-file">
                <small class="form-text text-muted">Max 2048KB per image</small>
                <button type="button" class="btn btn-sm btn-danger mt-2 d-none" data-upload-reset>X</button>
                <img class="img-thumbnail mt-2 d-none" style="max-width:120px;" data-upload-preview-image alt="Preview">
            </div>
            <div class="custom-control custom-checkbox mb-3"><input type="checkbox" name="is_published" value="1" class="custom-control-input" id="news_published" @checked(old('is_published', $news->is_published))><label class="custom-control-label" for="news_published">Published</label></div>
            <button class="btn btn-primary">Update news</button>
            <a href="{{ route('admin.news.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection
