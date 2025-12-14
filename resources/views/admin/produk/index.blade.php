@extends('admin.layout')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Daftar Menu Makanan</h3>
        <a href="{{ route('admin.produk.create') }}" class="btn btn-primary">+ Tambah Menu</a>
    </div>

    <table class="table table-bordered align-middle">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Foto</th>
                <th>Nama Menu</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($produk as $key => $item)
            <tr>
                <td>{{ $key + 1 }}</td>
                <td>
                    @if($item->gambar_produk)
                        <img src="{{ asset('storage/' . $item->gambar_produk) }}" width="80" class="img-thumbnail">
                    @else
                        <span class="text-muted">No Image</span>
                    @endif
                </td>
                <td>{{ $item->nama_produk }}</td>
                <td><span class="badge bg-secondary">{{ $item->kategori->nama_kategori ?? '-' }}</span></td>
                <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                <td>
                    <a href="{{ route('admin.produk.edit', $item->id_produk) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('admin.produk.destroy', $item->id_produk) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus menu ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endsection