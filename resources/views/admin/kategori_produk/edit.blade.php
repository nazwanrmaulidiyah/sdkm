@extends('admin.layouts.admin')

@section('title', 'Edit Kategori Produk')

@section('content')

<h2>Edit Kategori Produk</h2>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('kategori_produk.update', $data->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Nama Kategori:</label>
        <input type="text" name="nama_kategori" 
               class="form-control"
               value="{{ $data->nama_kategori }}" required>
    </div>

    <button class="btn btn-warning">Update</button>
    <a href="{{ route('kategori_produk.index') }}" class="btn btn-secondary">Kembali</a>
</form>

@endsection
