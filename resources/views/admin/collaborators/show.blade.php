@extends('admin.layouts.admin')

@section('title','Detail Collaborator')

@section('content')
    <a href="{{ route('admin.collaborators.index') }}">← Kembali</a>

    <h2>{{ $collaborator->name }}</h2>
    <p>{!! nl2br(e($collaborator->deskripsi)) !!}</p>

    @if($collaborator->gambar)
        <div><img src="{{ asset('storage/'.$collaborator->gambar) }}" alt="" style="max-width:400px"></div>
    @endif
@endsection
