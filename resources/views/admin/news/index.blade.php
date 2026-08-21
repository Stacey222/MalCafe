@extends('admin.layouts.app')

@section('title', 'News - MalCafe Admin')
@section('page_title', 'News')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Create news article</h6></div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.news.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="form-row">
                <div class="form-group col-md-6"><label>Title</label><input name="title" class="form-control" required></div>
                <div class="form-group col-md-6"><label>Caption</label><input name="caption" class="form-control"></div>
            </div>
            <div class="form-group" data-upload-preview>
                <label>Featured image</label>
                <input type="file" name="featured_image" accept="image/*" class="form-control-file">
                <small class="form-text text-muted">Max 2048KB</small>
                <button type="button" class="btn btn-sm btn-danger mt-2 d-none" data-upload-reset>X</button>
                <img class="img-thumbnail mt-2 d-none" style="max-width:120px;" data-upload-preview-image alt="Preview">
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" rows="5" class="form-control" required></textarea>
            </div>
            <div class="form-group" data-upload-preview>
                <label>Additional images</label>
                <input type="file" name="images[]" accept="image/*" multiple class="form-control-file">
                <small class="form-text text-muted">Max 2048KB per image</small>
                <button type="button" class="btn btn-sm btn-danger mt-2 d-none" data-upload-reset>X</button>
                <img class="img-thumbnail mt-2 d-none" style="max-width:120px;" data-upload-preview-image alt="Preview">
            </div>
            <div class="d-flex align-items-center justify-content-between">
                <div class="custom-control custom-checkbox">
                    <input type="checkbox" name="is_published" value="1" checked class="custom-control-input" id="news_published">
                    <label class="custom-control-label" for="news_published">Published</label>
                </div>
                <button class="btn btn-primary"><i class="fas fa-save fa-sm mr-1"></i> Save news</button>
            </div>
        </form>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">News list</h6></div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover mb-0">
                <thead class="thead-light"><tr><th>Title</th><th>Caption</th><th>Status</th><th class="text-right">Actions</th></tr></thead>
                <tbody>
                    @forelse ($newsItems as $news)
                        <tr>
                            <td class="font-weight-bold text-gray-900">{{ $news->title }}</td>
                            <td>{{ $news->caption ?: '-' }}</td>
                            <td><span class="badge {{ $news->is_published ? 'badge-success' : 'badge-secondary' }}">{{ $news->is_published ? 'Published' : 'Draft' }}</span></td>
                            <td class="text-right">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('admin.news.edit', $news) }}" class="btn btn-primary">Edit</a>
                                    <form method="POST" action="{{ route('admin.news.destroy', $news) }}">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-danger">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">No news yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $newsItems->links() }}</div>
    </div>
</div>
@endsection
