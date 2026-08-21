@extends('admin.layouts.app')

@section('title', 'Baristas - MalCafe Admin')
@section('page_title', 'Baristas')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Add barista</h6>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.baristas.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="form-row">
                <div class="form-group col-md-4">
                    <label>Name</label>
                    <input name="name" value="{{ old('name') }}" class="form-control" required>
                </div>
                <div class="form-group col-md-4">
                    <label>Position</label>
                    <input name="position" value="{{ old('position') }}" class="form-control" required>
                </div>
                <div class="form-group col-md-4">
                    <label>Instagram</label>
                    <input name="instagram" value="{{ old('instagram') }}" class="form-control" placeholder="@malcafe_barista">
                </div>
            </div>
            <div class="form-group" data-upload-preview>
                <label>Photo 9:16</label>
                <input type="file" name="photo" accept="image/*" class="form-control-file" required>
                <small class="form-text text-muted">Max 2048KB. Use a portrait photo with a 9:16 ratio.</small>
                <button type="button" class="btn btn-sm btn-danger mt-2 d-none" data-upload-reset>X</button>
                <img class="img-thumbnail mt-2 d-none" style="max-width:120px;" data-upload-preview-image alt="Preview">
            </div>
            <button class="btn btn-primary"><i class="fas fa-save fa-sm mr-1"></i> Save barista</button>
        </form>
    </div>
</div>

<div class="row">
    @forelse ($baristas as $barista)
        <div class="col-md-6 col-xl-3 mb-4">
            <div class="card shadow h-100">
                <img src="{{ $barista->photoUrl() }}" class="card-img-top" style="height: 300px; object-fit: cover;" alt="{{ $barista->name }}">
                <div class="card-body">
                    <h5 class="card-title font-weight-bold text-gray-900">{{ $barista->name }}</h5>
                    <p class="card-text text-muted mb-2">{{ $barista->position }}</p>
                    @if ($barista->instagram)
                        <a href="{{ $barista->instagramUrl() }}" target="_blank" rel="noopener" class="small text-primary">
                            <i class="fab fa-instagram mr-1"></i>{{ $barista->instagram }}
                        </a>
                    @endif
                </div>
                <div class="card-footer bg-white">
                    <div class="btn-group btn-group-sm">
                        <a href="{{ route('admin.baristas.edit', $barista) }}" class="btn btn-primary">Edit</a>
                        <form method="POST" action="{{ route('admin.baristas.destroy', $barista) }}">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="card shadow"><div class="card-body text-center text-muted">No baristas have been added yet.</div></div></div>
    @endforelse
</div>
<div class="mt-2">{{ $baristas->links() }}</div>
@endsection
