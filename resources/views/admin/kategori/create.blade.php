@extends('admin.layout')
@section('content')
<h3>Tambah Kategori</h3>
<div class="card col-md-6">
    <div class="card-body">
        <form action="{{ route('admin.kategori.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label>Nama Kategori</label>
                <input type="text" name="nama_kategori" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Nama Link (Opsional)</label>
                <input type="text" name="nama_link" class="form-control" placeholder="contoh: nasi-box">
            </div>
            <button type="submit" class="btn btn-success">Simpan</button>
            <a href="{{ route('admin.kategori.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection