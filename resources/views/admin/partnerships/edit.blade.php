@extends('admin.layouts.app')

@section('title', 'Edit Partnership - MalCafe Admin')
@section('page_title', 'Edit Partnership')

@section('content')
@include('admin.partnerships.form', [
    'partnership' => $partnership,
    'action' => route('admin.partnerships.update', $partnership),
    'method' => 'PUT',
])
@endsection
