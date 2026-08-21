@extends('admin.layouts.app')

@section('title', 'Add Partnership - MalCafe Admin')
@section('page_title', 'Add Partnership')

@section('content')
@include('admin.partnerships.form', [
    'partnership' => null,
    'action' => route('admin.partnerships.store'),
    'method' => 'POST',
])
@endsection
