@extends('admin.layouts.admin')

@section('title', 'Kategori Produk')

@section('content')

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="content-header">
    <h2>Kategori Produk</h2>
    <a href="{{ route('kategori_produk.create') }}" class="btn btn-primary">Tambah Kategori</a>
</div>

<table class="table table-striped">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Kategori</th>
            <th style="width: 180px;">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($kategori_produk as $i => $item)
        <tr>
            <td>{{ $i + 1 }}</td>
            <td>{{ $item->nama_kategori }}</td>
            <td>
                <div class="table-actions">
                    <a href="{{ route('kategori_produk.edit', $item->id) }}" 
                       class="btn btn-warning btn-sm">
                       Edit
                    </a>

                    <form action="{{ route('kategori_produk.destroy', $item->id) }}" 
                          method="POST">
                        @csrf 
                        @method('DELETE')

                        <button class="btn btn-danger btn-sm"
                                onclick="return confirm('Hapus kategori?')">
                            Hapus
                        </button>
                    </form>
                </div>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection
