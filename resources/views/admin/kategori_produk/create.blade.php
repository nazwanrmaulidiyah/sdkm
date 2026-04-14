@extends('admin.layouts.admin')

@section('title', 'Tambah Kategori Produk')

@section('content')

<h2>Tambah Kategori Produk</h2>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('kategori_produk.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label>Nama Kategori:</label>
        <input type="text" name="nama_kategori" class="form-control" required>
    </div>

    <button class="btn btn-success">Simpan</button>
    <a href="{{ route('kategori_produk.index') }}" class="btn btn-secondary">Kembali</a>
</form>

@endsection
