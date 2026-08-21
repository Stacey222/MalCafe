<div class="card shadow mb-4">
    <div class="card-body">
        <form method="POST" action="{{ $action }}" enctype="multipart/form-data">
            @csrf
            @if ($method !== 'POST') @method($method) @endif

            <div class="form-row">
                <div class="form-group col-md-5">
                    <label>Partner Name</label>
                    <input name="partner_name" value="{{ old('partner_name', $partnership?->partner_name) }}" class="form-control" required>
                </div>
                <div class="form-group col-md-4">
                    <label>Slug</label>
                    <input name="slug" value="{{ old('slug', $partnership?->slug) }}" class="form-control">
                </div>
                <div class="form-group col-md-3">
                    <label>Partner Type</label>
                    <select name="partner_type" class="form-control" required>
                        @foreach (['Brand','Community','Creator','Event','UMKM'] as $type)
                            <option value="{{ $type }}" @selected(old('partner_type', $partnership?->partner_type ?? 'Brand') === $type)>{{ $type }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-6" data-upload-preview>
                    <label>Logo/Image</label>
                    <input type="file" name="logo" accept="image/*" class="form-control-file">
                    <small class="form-text text-muted">Max 2048KB</small>
                    <button type="button" class="btn btn-sm btn-danger mt-2 d-none" data-upload-reset>X</button>
                    <img class="img-thumbnail mt-2 d-none" style="max-width:120px;" data-upload-preview-image alt="Preview">
                </div>
                <div class="form-group col-md-6" data-upload-preview>
                    <label>Campaign Image</label>
                    <input type="file" name="campaign_image" accept="image/*" class="form-control-file">
                    <small class="form-text text-muted">Max 2048KB</small>
                    <button type="button" class="btn btn-sm btn-danger mt-2 d-none" data-upload-reset>X</button>
                    <img class="img-thumbnail mt-2 d-none" style="max-width:120px;" data-upload-preview-image alt="Preview">
                </div>
            </div>

            <div class="form-group">
                <label>Description</label>
                <textarea name="description" rows="5" class="form-control">{{ old('description', $partnership?->description) }}</textarea>
            </div>

            <div class="form-row">
                <div class="form-group col-md-3">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        @foreach (['active','inactive'] as $status)
                            <option value="{{ $status }}" @selected(old('status', $partnership?->status ?? 'active') === $status)>{{ ucfirst($status) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-3">
                    <label>Sort Order</label>
                    <input type="number" min="0" name="sort_order" value="{{ old('sort_order', $partnership?->sort_order ?? 0) }}" class="form-control">
                </div>
                <div class="form-group col-md-6 d-flex align-items-end">
                    <div class="custom-control custom-checkbox">
                        <input type="checkbox" name="is_featured" value="1" class="custom-control-input" id="is_featured" @checked(old('is_featured', $partnership?->is_featured))>
                        <label class="custom-control-label" for="is_featured">Set as Main Collaboration / Featured</label>
                    </div>
                </div>
            </div>

            <button class="btn btn-primary">Save partnership</button>
            <a href="{{ route('admin.partnerships.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
