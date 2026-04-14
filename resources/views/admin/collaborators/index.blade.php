@extends('admin.layouts.admin')

@section('title','Collaborators')

@section('content')
    <a href="{{ route('admin.collaborators.create') }}" class="btn">+ Tambah Collaborator</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table">
        <thead>
            <tr>
                <th>#</th>
                <th>Nama</th>
                <th>Deskripsi</th>
                <th>Gambar</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($collaborators as $collab)
                <tr>
                    <td>{{ $loop->iteration + ($collaborators->currentPage()-1)*$collaborators->perPage() }}</td>
                    <td>{{ $collab->name }}</td>
                    <td style="max-width:300px;overflow:hidden;text-overflow:ellipsis;">{{ Str::limit($collab->deskripsi, 120) }}</td>
                    <td>
                        @if($collab->gambar)
                            <img src="{{ asset('storage/'.$collab->gambar) }}" alt="" width="80">
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.collaborators.show', $collab) }}">Lihat</a> |
                        <a href="{{ route('admin.collaborators.edit', $collab) }}">Edit</a> |
                        <form action="{{ route('admin.collaborators.destroy', $collab) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Hapus collaborator ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">Belum ada collaborator.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $collaborators->links() }}
@endsection
