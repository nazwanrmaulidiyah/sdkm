@extends('admin.layouts.admin')

@section('content')
<div class="container">
    <h1>Produk</h1>
    <a href="{{ route('admin.products.create') }}">Tambah Produk</a>

    @if(session('success')) <div>{{ session('success') }}</div> @endif

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Harga</th>
                <th>Gambar</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        @foreach($products as $p)
            <tr>
                <td>{{ $p->id }}</td>
                <td>{{ $p->nama_produk }}</td>
                <td>{{ number_format($p->harga,2,',','.') }}</td>
                <td>
                    @if($p->gambar)
                        <img src="{{ asset('storage/' . $p->gambar) }}" alt="" width="80">
                    @endif
                </td>
                <td>
                    <a href="{{ route('admin.products.edit', $p->id) }}">Edit</a>
                    <form action="{{ route('admin.products.destroy', $p->id) }}" method="POST" style="display:inline" onsubmit="return confirm('Hapus produk?')">
                        @csrf
                        @method('DELETE')
                        <button>Hapus</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    {{ $products->links() }}
</div>
@endsection
