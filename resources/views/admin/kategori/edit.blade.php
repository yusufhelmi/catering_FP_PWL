@extends('admin.layout')
@section('content')
<h3>Edit Kategori</h3>
<div class="card col-md-6">
    <div class="card-body">
        <form action="{{ route('admin.kategori.update', $kategori->id_kategori) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label>Nama Kategori</label>
                <input type="text" name="nama_kategori" class="form-control" value="{{ $kategori->nama_kategori }}" required>
            </div>
            <div class="mb-3">
                <label>Nama Link</label>
                <input type="text" name="nama_link" class="form-control" value="{{ $kategori->nama_link }}">
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('admin.kategori.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection