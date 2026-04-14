@extends('layouts.auth-layout')


@section('content')

<div class="left">
    <img src="{{ asset('images/maskot.png') }}" class="mascot">
</div>

<div class="right">
    <h2>Welcome Back!</h2>

    @if(session('error'))
        <p style="color:red; text-align:center;">{{ session('error') }}</p>
    @endif

    <form action="{{ url('/login') }}" method="POST">
        @csrf

        <label>Email:</label>
        <input type="email" name="email" required>

        <label>Password:</label>
        <input type="password" name="password" required>

        <button type="submit">Login</button>
    </form>

    <div class="social-login">
        <img src="{{ asset('images/google.png') }}">
        <img src="{{ asset('images/apple.png') }}">
        <img src="{{ asset('images/facebook.png') }}">
    </div>

    <p>Don’t have an account? 
        <a href="{{ url('/register') }}">Register</a>
    </p>
</div>

@endsection
