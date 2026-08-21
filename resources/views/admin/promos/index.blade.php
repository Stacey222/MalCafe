@extends('admin.layouts.app')

@section('title', 'Promo - MalCafe Admin')
@section('page_title', 'Promo')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Create promo</h6>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.promos.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label>Promo title</label>
                    <input name="title" class="form-control" placeholder="Weekend bundle" required>
                    <small class="form-text text-muted">Short headline shown on the landing page.</small>
                </div>
                <div class="form-group col-md-6" data-upload-preview>
                    <label>Promo image</label>
                    <input type="file" name="image" accept="image/*" class="form-control-file">
                    <small class="form-text text-muted">Max 2048KB</small>
                    <button type="button" class="btn btn-sm btn-danger mt-2 d-none" data-upload-reset>X</button>
                    <img class="img-thumbnail mt-2 d-none" style="max-width:120px;" data-upload-preview-image alt="Preview">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label>Start date</label>
                    <input type="date" name="start_date" class="form-control" required>
                    <small class="form-text text-muted">Promo becomes valid from this date.</small>
                </div>
                <div class="form-group col-md-6">
                    <label>End date</label>
                    <input type="date" name="end_date" class="form-control" required>
                    <small class="form-text text-muted">Promo stops showing after this date.</small>
                </div>
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" rows="4" class="form-control" placeholder="Promo details"></textarea>
            </div>
            <div class="form-row align-items-center">
                <div class="form-group col-md-3">
                    <div class="custom-control custom-checkbox">
                        <input type="checkbox" name="is_popup" value="1" class="custom-control-input" id="is_popup">
                        <label class="custom-control-label" for="is_popup">Popup promo</label>
                    </div>
                </div>
                <div class="form-group col-md-3">
                    <div class="custom-control custom-checkbox">
                        <input type="checkbox" name="is_active" value="1" class="custom-control-input" id="promo_active" checked>
                        <label class="custom-control-label" for="promo_active">Active</label>
                    </div>
                </div>
                <div class="form-group col-md-6 text-md-right">
                    <button class="btn btn-primary"><i class="fas fa-save fa-sm mr-1"></i> Save promo</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Promo list</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover mb-0">
                <thead class="thead-light">
                    <tr><th>Title</th><th>Dates</th><th>Flags</th><th class="text-right">Actions</th></tr>
                </thead>
                <tbody>
                    @forelse ($promos as $promo)
                        <tr>
                            <td class="font-weight-bold text-gray-900">{{ $promo->title }}</td>
                            <td>{{ $promo->start_date?->format('d M Y') }} - {{ $promo->end_date?->format('d M Y') }}</td>
                            <td>
                                <span class="badge {{ $promo->is_active ? 'badge-success' : 'badge-secondary' }}">{{ $promo->is_active ? 'Active' : 'Inactive' }}</span>
                                @if ($promo->is_popup)<span class="badge badge-warning">Popup</span>@endif
                            </td>
                            <td class="text-right">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('admin.promos.edit', $promo) }}" class="btn btn-primary">Edit</a>
                                    <form method="POST" action="{{ route('admin.promos.destroy', $promo) }}">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-danger">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">No promos found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $promos->links() }}</div>
    </div>
</div>
@endsection
