@extends('auth.layout')

@section('title', 'Login - MalCafe Admin')
@section('heading', 'Welcome Back!')
@section('subheading', 'Login to manage MalCafe.')

@section('content')
<form method="POST" action="{{ route('login') }}" class="user">
    @csrf
    <div class="form-group">
        <input type="email" name="email" value="{{ old('email') }}" class="form-control form-control-user" placeholder="Email Address" required autofocus autocomplete="username">
    </div>
    <div class="form-group">
        <input type="password" name="password" class="form-control form-control-user" placeholder="Password" required autocomplete="current-password">
    </div>
    <div class="form-group">
        <div class="custom-control custom-checkbox small">
            <input type="checkbox" name="remember" class="custom-control-input" id="remember">
            <label class="custom-control-label" for="remember">Remember me</label>
        </div>
    </div>
    <button class="btn btn-primary btn-user btn-block">Login</button>
    @if (Route::has('password.request'))
        <hr>
        <div class="text-center"><a class="small" href="{{ route('password.request') }}">Forgot Password?</a></div>
    @endif
    @if (Route::has('register'))
        <div class="text-center"><a class="small" href="{{ route('register') }}">Create an Account!</a></div>
    @endif
</form>
@endsection
