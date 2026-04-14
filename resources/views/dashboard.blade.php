@extends('layouts.app')
@section('title','Dashboard')
@section('content')
<div class="py-10">
  <h1 class="text-3xl text-brandText">Hello, {{ auth()->user()->name }}</h1>
  <form action="{{ route('logout') }}" method="POST" class="mt-4">
    @csrf
    <button type="submit" class="px-4 py-2 bg-brandDark text-white rounded">Logout</button>
  </form>
</div>
@endsection
