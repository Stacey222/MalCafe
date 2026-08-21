@extends('admin.layouts.app')

@section('title', 'Menu - MalCafe Admin')
@section('page_title', 'Menu')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Menu Management</h1>
</div>

<div class="row">
    <div class="col-xl-4 mb-4">
        <div class="card shadow h-100">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Add category</h6>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.menus.categories.store') }}">
                    @csrf
                    <div class="form-group">
                        <label for="category_name">Category name</label>
                        <input id="category_name" name="name" class="form-control" placeholder="Coffee" required>
                    </div>
                    <div class="form-group">
                        <label for="category_slug">Slug <span class="text-muted">(optional)</span></label>
                        <input id="category_slug" name="slug" class="form-control" placeholder="coffee">
                        <small class="form-text text-muted">Leave empty to generate automatically.</small>
                    </div>
                    <button class="btn btn-primary">
                        <i class="fas fa-save fa-sm mr-1"></i> Save category
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-xl-8 mb-4">
        <div class="card shadow h-100">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Add sub-menu / menu item</h6>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.menus.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label>Category</label>
                            <select name="category_id" class="form-control" required>
                                <option value="">Choose category</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Menu name</label>
                            <input name="name" class="form-control" placeholder="Orange Squash" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label>Price</label>
                            <input type="number" step="0.01" min="0" name="price" class="form-control" placeholder="27000" required>
                        </div>
                        <div class="form-group col-md-6" data-upload-preview>
                            <label>Upload image</label>
                            <input type="file" name="image" accept="image/*" class="form-control-file">
                            <small class="form-text text-muted">Max 2048KB</small>
                            <button type="button" class="btn btn-sm btn-danger mt-2 d-none" data-upload-reset>X</button>
                            <img class="img-thumbnail mt-2 d-none" style="max-width: 120px;" data-upload-preview-image alt="Preview">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" rows="4" class="form-control" placeholder="Short menu description"></textarea>
                    </div>
                    <div class="form-row align-items-center">
                        <div class="form-group col-md-4">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" name="is_best_seller" value="1" class="custom-control-input" id="is_best_seller">
                                <label class="custom-control-label" for="is_best_seller">Set bestseller</label>
                            </div>
                        </div>
                        <div class="form-group col-md-4">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" name="is_active" value="1" class="custom-control-input" id="is_active" checked>
                                <label class="custom-control-label" for="is_active">Show menu</label>
                            </div>
                        </div>
                        <div class="form-group col-md-4 text-md-right">
                            <button class="btn btn-primary">
                                <i class="fas fa-save fa-sm mr-1"></i> Save menu
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-xl-4 mb-4">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Categories</h6>
            </div>
            <div class="card-body">
                @forelse ($categories as $category)
                    <div class="d-flex align-items-center justify-content-between border-bottom py-2">
                        <div>
                            <div class="font-weight-bold text-gray-900">{{ $category->name }}</div>
                            <div class="small text-muted">{{ $category->slug }}</div>
                        </div>
                        <form method="POST" action="{{ route('admin.menus.categories.destroy', $category) }}">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                        </form>
                    </div>
                @empty
                    <p class="text-muted mb-0">No categories yet.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-xl-8 mb-4">
        <div class="card shadow">
            <div class="card-header py-3">
                <form class="form-row align-items-end">
                    <div class="form-group col-md-5 mb-md-0">
                        <label class="small font-weight-bold text-primary">Search</label>
                        <input name="search" value="{{ request('search') }}" class="form-control" placeholder="Search menu">
                    </div>
                    <div class="form-group col-md-5 mb-md-0">
                        <label class="small font-weight-bold text-primary">Category</label>
                        <select name="category_id" class="form-control">
                            <option value="">All categories</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group col-md-2 mb-md-0">
                        <button class="btn btn-primary btn-block"><i class="fas fa-filter fa-sm mr-1"></i> Filter</button>
                    </div>
                </form>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>Menu</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Status</th>
                                <th class="text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($menus as $menu)
                                <tr>
                                    <td class="font-weight-bold text-gray-900">{{ $menu->name }}</td>
                                    <td>{{ $menu->category?->name }}</td>
                                    <td>Rp {{ number_format($menu->price, 0, ',', '.') }}</td>
                                    <td>
                                        <span class="badge {{ $menu->is_active ? 'badge-success' : 'badge-secondary' }}">{{ $menu->is_active ? 'Shown' : 'Hidden' }}</span>
                                        @if ($menu->is_best_seller)
                                            <span class="badge badge-warning">Best</span>
                                        @endif
                                    </td>
                                    <td class="text-right">
                                        <div class="btn-toolbar justify-content-end" role="toolbar">
                                            <div class="btn-group btn-group-sm mb-2 mr-2">
                                                <a href="{{ route('admin.menus.edit', $menu) }}" class="btn btn-primary">Edit</a>
                                                <form method="POST" action="{{ route('admin.menus.bestseller', $menu) }}">
                                                    @csrf @method('PATCH')
                                                    <button class="btn btn-warning">Best</button>
                                                </form>
                                                <form method="POST" action="{{ route('admin.menus.toggle', $menu) }}">
                                                    @csrf @method('PATCH')
                                                    <button class="btn btn-info">{{ $menu->is_active ? 'Hide' : 'Show' }}</button>
                                                </form>
                                            </div>
                                            <form method="POST" action="{{ route('admin.menus.destroy', $menu) }}" class="mb-2">
                                                @csrf @method('DELETE')
                                                <button class="btn btn-danger btn-sm">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted py-4">No menu items found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">{{ $menus->links() }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
