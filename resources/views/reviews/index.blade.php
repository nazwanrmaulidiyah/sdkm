@extends('layouts.app')

@section('content')
<div class="px-6 md:px-20 py-12">

  {{-- Back --}}
  <div class="mb-6">
    <a href="{{ url()->previous() }}" class="text-[#5a2420] underline">← Back to Product</a>
  </div>

  <h2 class="text-3xl font-bold text-[#5a2420] mb-6">All Customer Reviews</h2>

  {{-- Reviews list container (big rounded border like UI) --}}
  <div class="bg-white border-2 border-[#8d2f29] rounded-xl p-6 mb-8">
    @if($reviews->count() === 0)
      <p class="text-gray-600">Belum ada review untuk produk ini.</p>
    @else
      <div class="space-y-6">
        @foreach($reviews as $rev)
          @php
            $author = $rev->author_name ?? optional($rev->user)->name ?? 'Anonymous';
            $time = $rev->created_at ? $rev->created_at->diffForHumans() : '';
            $body = $rev->body ?? $rev->comment ?? '-';
            $rating = (int) ($rev->rating ?? 0);
          @endphp

          <div class="flex items-start gap-4">
            {{-- avatar circle --}}
            <div class="w-12 h-12 rounded-full bg-[#6d2a2a] flex-shrink-0"></div>

            <div class="flex-1">
              <div class="flex items-start">
                <div>
                  <p class="text-sm font-semibold text-[#5a2420]">{{ $author }}</p>
                  <p class="text-xs text-gray-400">{{ $time }}</p>
                </div>

                {{-- rating at right --}}
                <div class="ml-auto text-yellow-500 text-sm flex items-center gap-1">
                  @for ($i = 1; $i <= 5; $i++)
                    @if ($i <= $rating)
                      <span aria-hidden="true">★</span>
                    @else
                      <span class="text-gray-300" aria-hidden="true">★</span>
                    @endif
                  @endfor
                </div>
              </div>

              <p class="mt-3 text-sm text-gray-700">{{ $body }}</p>
            </div>
          </div>

        @endforeach
      </div>
    @endif
  </div>

  {{-- Review form container (big rounded border like UI) --}}
  <div class="bg-white border-2 border-[#8d2f29] rounded-xl p-6 mb-12">
    <form action="{{ route('reviews.store') }}" method="POST" class="space-y-6">
      @csrf
      <input type="hidden" name="product_id" value="{{ $productId }}">

      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        {{-- Name --}}
        <div>
          <label class="text-sm font-medium text-gray-700">Your Name:</label>

          @auth
            <input name="author_name" value="{{ old('author_name', auth()->user()->name) }}"
                   class="w-full border p-3 rounded-full mt-2 bg-gray-50" readonly>
          @else
            <input name="author_name" value="{{ old('author_name') }}"
                   class="w-full border p-3 rounded-full mt-2" placeholder="John Doe">
          @endauth
        </div>

        {{-- Email --}}
        <div>
          <label class="text-sm font-medium text-gray-700">Your Email:</label>

          @auth
            <input name="author_email" value="{{ old('author_email', auth()->user()->email) }}"
                   class="w-full border p-3 rounded-full mt-2 bg-gray-50" readonly>
          @else
            <input name="author_email" value="{{ old('author_email') }}"
                   class="w-full border p-3 rounded-full mt-2" placeholder="person@gmail.com">
          @endauth
        </div>
      </div>

      {{-- Body textarea --}}
      <div>
        <label class="text-sm font-medium text-gray-700">Write your review...</label>
        <textarea name="body" rows="4" class="w-full border p-4 rounded-md mt-2" placeholder="Write your review...">{{ old('body') }}</textarea>
      </div>

      <div class="flex items-center justify-between">
        <div class="flex items-center gap-4">
          <p class="text-sm text-gray-700">Your Ratings:</p>

          <select name="rating" class="border rounded px-3 py-2 text-sm">
            <option value="5" {{ old('rating')==5 ? 'selected':'' }}>★★★★★</option>
            <option value="4" {{ old('rating')==4 ? 'selected':'' }}>★★★★☆</option>
            <option value="3" {{ old('rating')==3 ? 'selected':'' }}>★★★☆☆</option>
            <option value="2" {{ old('rating')==2 ? 'selected':'' }}>★★☆☆☆</option>
            <option value="1" {{ old('rating')==1 ? 'selected':'' }}>★☆☆☆☆</option>
          </select>
        </div>

        {{-- Submit: only allow posting if logged in --}}
        @auth
          <button type="submit" class="bg-[#6d2a2a] text-white px-6 py-2 rounded-full">Post Review</button>
        @else
          <a href="{{ route('login') }}" class="bg-[#6d2a2a] text-white px-6 py-2 rounded-full">Login to Post Review</a>
        @endauth
      </div>
    </form>
  </div>

  {{-- Pagination (centered) --}}
  <div class="flex justify-center">
    {{ $reviews->links() }}
  </div>

</div>
@endsection
