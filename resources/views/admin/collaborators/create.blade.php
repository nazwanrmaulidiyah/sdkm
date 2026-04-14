@extends('admin.layouts.admin')

@section('title','Tambah Collaborator')

@section('content')
    <a href="{{ route('admin.collaborators.index') }}">← Kembali</a>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul>@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul>
        </div>
    @endif

    <form action="{{ route('admin.collaborators.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div>
            <label>Nama</label>
            <input type="text" name="name" value="{{ old('name') }}" required>
        </div>

        <div>
            <label>Deskripsi</label>
            <textarea name="deskripsi" rows="4">{{ old('deskripsi') }}</textarea>
        </div>

        <div>
            <label>Gambar</label>
            <input type="file" name="gambar" accept="image/*">
        </div>

        <div>
            <button type="submit">Simpan</button>
        </div>
    </form>
@endsection
