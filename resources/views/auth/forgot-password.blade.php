@extends('auth.layout')

@section('title', 'Forgot Password - MalCafe Admin')
@section('heading', 'Forgot Your Password?')
@section('subheading', 'Enter your email and we will send a reset link.')

@section('content')
<form method="POST" action="{{ route('password.email') }}" class="user">
    @csrf
    <div class="form-group">
        <input type="email" name="email" value="{{ old('email') }}" class="form-control form-control-user" placeholder="Email Address" required autofocus>
    </div>
    <button class="btn btn-primary btn-user btn-block">Send Reset Link</button>
    <hr>
    <div class="text-center"><a class="small" href="{{ route('login') }}">Back to login</a></div>
</form>
@endsection
