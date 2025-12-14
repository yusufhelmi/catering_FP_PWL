@extends('admin.layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Daftar Kategori Menu</h3>
    <a href="{{ route('admin.kategori.create') }}" class="btn btn-primary">+ Tambah Kategori</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th width="50">No</th>
                    <th>Nama Kategori</th>
                    <th>Slug / Link</th>
                    <th width="150">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($kategori as $key => $kat)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $kat->nama_kategori }}</td>
                    <td>{{ $kat->nama_link }}</td>
                    <td>
                        <a href="{{ route('admin.kategori.edit', $kat->id_kategori) }}" class="btn btn-warning btn-sm">Edit</a>
                        
                        <form action="{{ route('admin.kategori.destroy', $kat->id_kategori) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection