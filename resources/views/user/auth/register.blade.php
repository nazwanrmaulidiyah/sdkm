@extends('layouts.auth-layout')

@section('content')

<div class="left">
    <img src="{{ asset('images/maskot.png') }}" class="mascot">
</div>

<div class="right">

    <h2>Please Fill out form to Register!</h2>

    {{-- Success message --}}
    @if(session('success'))
        <p style="color:green; text-align:center;">{{ session('success') }}</p>
    @endif

    {{-- Error message --}}
    @if ($errors->any())
        <div class="error-box">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ url('/register') }}" method="POST">
        @csrf

        <label>Full Name:</label>
        <input type="text" name="full_name" value="{{ old('full_name') }}" required>

        <label>Username:</label>
        <input type="text" name="username" value="{{ old('username') }}" required>

        <label>Email:</label>
        <input type="email" name="email" value="{{ old('email') }}" required>

        <label>Password:</label>
        <input type="password" name="password" required>

        <label>Confirm Password:</label>
        <input type="password" name="confirm_password" required>

        <button type="submit">Register</button>
    </form>

    <div class="social-login">
        <img src="{{ asset('images/google.png') }}">
        <img src="{{ asset('images/apple.png') }}">
        <img src="{{ asset('images/facebook.png') }}">
    </div>

    <p>Already have an account? 
        <a href="{{ url('/login') }}">Login</a>
    </p>

</div>

@endsection
