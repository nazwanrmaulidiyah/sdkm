@extends('admin.layouts.admin')

@section('title','Edit Collaborator')

@section('content')
    <a href="{{ route('admin.collaborators.index') }}">← Kembali</a>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul>@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul>
        </div>
    @endif

    <form action="{{ route('admin.collaborators.update', $collaborator) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div>
            <label>Nama</label>
            <input type="text" name="name" value="{{ old('name', $collaborator->name) }}" required>
        </div>

        <div>
            <label>Deskripsi</label>
            <textarea name="deskripsi" rows="4">{{ old('deskripsi', $collaborator->deskripsi) }}</textarea>
        </div>

        <div>
            <label>Gambar</label>
            @if($collaborator->gambar)
                <div><img src="{{ asset('storage/'.$collaborator->gambar) }}" width="120" alt=""></div>
            @endif
            <input type="file" name="gambar" accept="image/*">
        </div>

        <div>
            <button type="submit">Update</button>
        </div>
    </form>
@endsection
