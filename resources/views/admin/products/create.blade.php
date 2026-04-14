@extends('admin.layouts.admin')

@section('content')
<div class="container">
    <h1>Tambah Produk</h1>

    @if ($errors->any())
      <div>
        <ul>
          @foreach ($errors->all() as $e)
            <li>{{ $e }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div>
            <label>Nama Produk</label>
            <input type="text" name="nama_produk" value="{{ old('nama_produk') }}" required>
        </div>
        <div>
            <label>Deskripsi</label>
            <textarea name="deskripsi">{{ old('deskripsi') }}</textarea>
        </div>
        <div>
            <label>Harga</label>
            <input type="number" step="0.01" name="harga" value="{{ old('harga', 0) }}" required>
        </div>
        <div>
            <label>Gambar</label>
            <input type="file" name="gambar" accept="image/*">
        </div>
        <button type="submit">Simpan</button>
    </form>
</div>
@endsection
