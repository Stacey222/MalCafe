@extends('auth.layout')

@section('title', 'Reset Password - MalCafe Admin')
@section('heading', 'Reset Password')
@section('subheading', 'Choose a new password for your account.')

@section('content')
<form method="POST" action="{{ route('password.store') }}" class="user">
    @csrf
    <input type="hidden" name="token" value="{{ $request->route('token') }}">
    <div class="form-group"><input type="email" name="email" value="{{ old('email', $request->email) }}" class="form-control form-control-user" placeholder="Email Address" required autofocus></div>
    <div class="form-group"><input type="password" name="password" class="form-control form-control-user" placeholder="New Password" required></div>
    <div class="form-group"><input type="password" name="password_confirmation" class="form-control form-control-user" placeholder="Confirm New Password" required></div>
    <button class="btn btn-primary btn-user btn-block">Reset Password</button>
</form>
@endsection
