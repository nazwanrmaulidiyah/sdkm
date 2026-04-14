@extends('layouts.app')
@section('title','Register')
@section('content')
<div class="flex items-center gap-8 py-8">
  <div class="w-2/3">
    <img src="/images/mascot-left.png" alt="mascot" class="object-cover h-[80vh] w-full" />
  </div>

  <div class="w-1/3">
    <div class="max-w-md mx-auto">
      <h3 class="text-center font-semibold text-brandText">Please Fill out form to Register!</h3>

      <form action="{{ url('/register') }}" method="POST" class="mt-6 space-y-4">
        @csrf
        <label class="block text-sm text-brandText">Full name:</label>
        <input name="name" value="{{ old('name') }}" class="w-full rounded-pill py-3 px-4 input-shadow bg-white" />

        <label class="block text-sm text-brandText">Username:</label>
        <input name="username" value="{{ old('username') }}" class="w-full rounded-pill py-3 px-4 input-shadow bg-white" />

        <label class="block text-sm text-brandText">Email:</label>
        <input type="email" name="email" value="{{ old('email') }}" class="w-full rounded-pill py-3 px-4 input-shadow bg-white" />

        <label class="block text-sm text-brandText">Password:</label>
        <input type="password" name="password" class="w-full rounded-pill py-3 px-4 input-shadow bg-white" />

        <label class="block text-sm text-brandText">Confirm Password:</label>
        <input type="password" name="password_confirmation" class="w-full rounded-pill py-3 px-4 input-shadow bg-white" />

        <button type="submit" class="w-full mt-4 py-3 rounded-pill bg-brandDark text-white">Register</button>
      </form>

      <div class="text-center mt-4 space-x-4">
        <img src="/images/icon-google.png" class="inline h-8" alt="google" />
        <img src="/images/icon-apple.png" class="inline h-8" alt="apple" />
        <img src="/images/icon-fb.png" class="inline h-8" alt="fb" />
      </div>

      <p class="text-center mt-6 text-brandText">Yes i have an account? <a href="{{ route('login') }}" class="underline">Login</a></p>
    </div>
  </div>
</div>
@endsection
