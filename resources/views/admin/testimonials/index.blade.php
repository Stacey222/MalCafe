@extends('admin.layouts.app')

@section('title', 'Testimonials - MalCafe Admin')
@section('page_title', 'Customer Feedback')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Add customer feedback</h6>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.testimonials.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="form-row">
                <div class="form-group col-md-5">
                    <label>Name</label>
                    <input name="customer_name" class="form-control" placeholder="Customer name" required>
                </div>
                <div class="form-group col-md-2">
                    <label>Star rating</label>
                    <select name="rating" class="form-control" required>
                        @for ($rating = 5; $rating >= 1; $rating--)
                            <option value="{{ $rating }}">{{ $rating }}</option>
                        @endfor
                    </select>
                </div>
                <div class="form-group col-md-3" data-upload-preview>
                    <label>Optional photo</label>
                    <input type="file" name="avatar" accept="image/*" class="form-control-file">
                    <small class="form-text text-muted">Max 2048KB</small>
                    <button type="button" class="btn btn-sm btn-danger mt-2 d-none" data-upload-reset>X</button>
                    <img class="img-thumbnail mt-2 d-none" style="max-width:120px;" data-upload-preview-image alt="Preview">
                </div>
                <div class="form-group col-md-2">
                    <label class="d-block">Privacy</label>
                    <div class="custom-control custom-checkbox mt-2">
                        <input type="checkbox" name="is_anonymous" value="1" class="custom-control-input" id="testimonial_anonymous">
                        <label class="custom-control-label" for="testimonial_anonymous">Anonymous</label>
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label>Kritik, saran, or personal experience</label>
                <textarea name="review" rows="4" class="form-control" required></textarea>
            </div>
            <button class="btn btn-primary"><i class="fas fa-save fa-sm mr-1"></i> Save testimonial</button>
        </form>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Feedback list</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover mb-0">
                <thead class="thead-light">
                    <tr><th>Name</th><th>Rating</th><th>Feedback</th><th class="text-right">Actions</th></tr>
                </thead>
                <tbody>
                    @forelse ($testimonials as $testimonial)
                        <tr>
                            <td class="font-weight-bold text-gray-900">{{ $testimonial->is_anonymous ? 'Anonymous' : $testimonial->customer_name }}</td>
                            <td><span class="badge badge-warning">{{ $testimonial->rating }}/5</span></td>
                            <td>{{ $testimonial->review }}</td>
                            <td class="text-right">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('admin.testimonials.edit', $testimonial) }}" class="btn btn-primary">Edit</a>
                                    <form method="POST" action="{{ route('admin.testimonials.destroy', $testimonial) }}">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-danger">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">No feedback yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $testimonials->links() }}</div>
    </div>
</div>
@endsection
