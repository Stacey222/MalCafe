@extends('admin.layouts.app')

@section('title', 'Edit Career - MalCafe Admin')
@section('page_title', 'Edit Career')

@section('content')
<div class="card shadow mb-4"><div class="card-body">
    <form method="POST" action="{{ route('admin.careers.update', $career) }}">
        @csrf @method('PUT')
        <div class="form-row">
            <div class="form-group col-md-4"><label>Position title</label><select name="title" class="form-control" required>@foreach(['barista','chef','waiters','general manager','cashier','store head'] as $title)<option value="{{ $title }}" @selected(old('title', $career->title) === $title)>{{ ucfirst($title) }}</option>@endforeach</select></div>
            <div class="form-group col-md-4"><label>Department</label><input name="department" value="{{ old('department', $career->department) }}" class="form-control"></div>
            <div class="form-group col-md-4"><label>Location</label><input name="location" value="{{ old('location', $career->location) }}" class="form-control"></div>
            <div class="form-group col-md-4"><label>Employment type</label><input name="employment_type" value="{{ old('employment_type', $career->employment_type) }}" class="form-control"></div>
            <div class="form-group col-md-4"><label>Work type</label><input name="work_type" value="{{ old('work_type', $career->work_type) }}" class="form-control"></div>
        </div>
        <div class="form-group"><label>Description</label><textarea name="description" rows="4" class="form-control" required>{{ old('description', $career->description) }}</textarea></div>
        <div class="form-group"><label>Requirements</label><textarea name="requirements" rows="4" class="form-control">{{ old('requirements', $career->requirements) }}</textarea></div>
        <div class="custom-control custom-checkbox mb-3"><input type="checkbox" name="is_active" value="1" class="custom-control-input" id="edit_career_active" @checked($career->is_active)><label class="custom-control-label" for="edit_career_active">Available on landing page</label></div>
        <button class="btn btn-primary">Update position</button>
        <a href="{{ route('admin.careers.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div></div>
@endsection
