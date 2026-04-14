@extends('layouts.app')

@section('title', $collaborator->name)

@section('content')
<div class="container mx-auto px-4 py-12">
  <div class="max-w-4xl mx-auto bg-white rounded-2xl p-8 shadow">
    <div class="flex gap-6 items-center">
      <img src="{{ $collaborator->photo ?? '/images/default-avatar.png' }}" class="h-36 w-36 object-cover rounded-lg" alt="">
      <div>
        <h2 class="text-2xl font-semibold text-[#7a3b32]">{{ $collaborator->name }}</h2>
        <p class="text-sm text-gray-500">{{ $collaborator->role }}</p>
        <p class="mt-3 text-sm text-gray-600">{{ $collaborator->bio }}</p>
      </div>
    </div>
  </div>
</div>
@endsection
