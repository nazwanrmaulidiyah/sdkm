{{-- resources/views/admin/products/edit.blade.php --}}
@extends('admin.layouts.admin')

@section('content')
<h1>Edit Produk</h1>

@if ($errors->any())
    <div style="color:red;">
        <ul>
            @foreach ($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div>
        <label>Nama Produk</label>
        <input type="text" name="nama_produk" value="{{ old('nama_produk', $product->nama_produk ?? $product->name) }}" required>
    </div>

    <div>
        <label>Deskripsi</label>
        <textarea name="deskripsi">{{ old('deskripsi', $product->deskripsi ?? $product->description) }}</textarea>
    </div>

    <div>
        <label>Harga (angka saja)</label>
        <input type="number" name="harga" value="{{ old('harga', $product->harga ?? $product->price) }}" required>
    </div>

    <div>
        <label>Gambar (kosongkan jika tidak ingin mengganti)</label>
        <input type="file" name="gambar" accept="image/*">
    </div>

    @if($product->image_url)
        <div style="margin-top:10px;">
            <p>Gambar saat ini:</p>
            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" style="max-width:200px;">
        </div>
    @endif

    <div style="margin-top:15px;">
        <button type="submit">Update</button>
    </div>
</form>
@endsection
