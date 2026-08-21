@extends('auth.layout')

@section('title', 'Register - MalCafe Admin')
@section('heading', 'Create an Account!')
@section('subheading', 'Register a MalCafe user.')

@section('content')
<form method="POST" action="{{ route('register') }}" class="user">
    @csrf
    <div class="form-group"><input type="text" name="name" value="{{ old('name') }}" class="form-control form-control-user" placeholder="Full Name" required autofocus></div>
    <div class="form-group"><input type="email" name="email" value="{{ old('email') }}" class="form-control form-control-user" placeholder="Email Address" required></div>
    <div class="form-group row">
        <div class="col-sm-6 mb-3 mb-sm-0"><input type="password" name="password" class="form-control form-control-user" placeholder="Password" required></div>
        <div class="col-sm-6"><input type="password" name="password_confirmation" class="form-control form-control-user" placeholder="Repeat Password" required></div>
    </div>
    <button class="btn btn-primary btn-user btn-block">Register Account</button>
    <hr>
    <div class="text-center"><a class="small" href="{{ route('login') }}">Already have an account? Login!</a></div>
</form>
@endsection
