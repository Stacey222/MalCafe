@extends('admin.layouts.app')

@section('title', 'Gallery - MalCafe Admin')
@section('page_title', 'Gallery')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Upload gallery image</h6>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.galleries.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="form-row">
                <div class="form-group col-md-4">
                    <label>Category</label>
                    <select name="category" class="form-control" required>
                        <option value="">Choose category</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->slug }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-4" data-upload-preview>
                    <label>Image</label>
                    <input type="file" name="image" accept="image/*" class="form-control-file" required>
                    <small class="form-text text-muted">Max 2048KB</small>
                    <button type="button" class="btn btn-sm btn-danger mt-2 d-none" data-upload-reset>X</button>
                    <img class="img-thumbnail mt-2 d-none" style="max-width:120px;" data-upload-preview-image alt="Preview">
                </div>
                <div class="form-group col-md-4">
                    <label>Caption</label>
                    <textarea name="caption" rows="3" class="form-control" placeholder="Gallery caption"></textarea>
                </div>
            </div>
            <button class="btn btn-primary"><i class="fas fa-upload fa-sm mr-1"></i> Upload image</button>
        </form>
    </div>
</div>

<div class="row">
    @forelse ($galleries as $gallery)
        <div class="col-sm-6 col-lg-3 mb-4">
            <div class="card shadow h-100">
                <img src="{{ \Illuminate\Support\Facades\Storage::url($gallery->image) }}" class="card-img-top" style="height: 170px; object-fit: cover;" alt="{{ $gallery->caption }}">
                <div class="card-body">
                    <span class="badge badge-info mb-2">{{ $gallery->category }}</span>
                    <p class="card-text small text-gray-800">{{ $gallery->caption ?: 'No caption' }}</p>
                    <form method="POST" action="{{ route('admin.galleries.destroy', $gallery) }}">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card shadow"><div class="card-body text-center text-muted">No gallery images yet.</div></div>
        </div>
    @endforelse
</div>
<div class="mt-2">{{ $galleries->links() }}</div>
@endsection
