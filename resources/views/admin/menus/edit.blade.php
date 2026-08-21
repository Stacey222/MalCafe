@extends('admin.layouts.app')

@section('title', 'Edit Menu - MalCafe Admin')
@section('page_title', 'Edit Menu')

@section('content')
<div class="card shadow mb-4">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.menus.update', $menu) }}" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="form-row">
                <div class="form-group col-md-4"><label>Category</label><select name="category_id" class="form-control" required>@foreach ($categories as $category)<option value="{{ $category->id }}" @selected($menu->category_id === $category->id)>{{ $category->name }}</option>@endforeach</select></div>
                <div class="form-group col-md-4"><label>Name</label><input name="name" value="{{ old('name', $menu->name) }}" class="form-control" required></div>
                <div class="form-group col-md-4"><label>Price</label><input type="number" step="0.01" min="0" name="price" value="{{ old('price', $menu->price) }}" class="form-control" required></div>
            </div>
            <div class="form-group" data-upload-preview>
                <label>Replace image</label><input type="file" name="image" accept="image/*" class="form-control-file">
                <small class="form-text text-muted">Max 2048KB</small>
                <button type="button" class="btn btn-sm btn-danger mt-2 d-none" data-upload-reset>X</button>
                <img class="img-thumbnail mt-2 d-none" style="max-width:120px;" data-upload-preview-image alt="Preview">
            </div>
            <div class="form-group"><label>Description</label><textarea name="description" rows="4" class="form-control">{{ old('description', $menu->description) }}</textarea></div>
            <div class="form-row align-items-center">
                <div class="form-group col-md-3"><div class="custom-control custom-checkbox"><input type="checkbox" name="is_best_seller" value="1" class="custom-control-input" id="edit_best" @checked($menu->is_best_seller)><label class="custom-control-label" for="edit_best">Bestseller</label></div></div>
                <div class="form-group col-md-3"><div class="custom-control custom-checkbox"><input type="checkbox" name="is_active" value="1" class="custom-control-input" id="edit_active" @checked($menu->is_active)><label class="custom-control-label" for="edit_active">Active</label></div></div>
            </div>
            <button class="btn btn-primary">Update menu</button>
            <a href="{{ route('admin.menus.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection
