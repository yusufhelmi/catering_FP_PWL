@extends('admin.layout')

@section('content')
    <h3>Tambah Menu Baru</h3>
    <div class="card mt-3" style="max-width: 600px">
        <div class="card-body">
            <form action="{{ route('admin.produk.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label>Nama Menu</label>
                    <input type="text" name="nama_produk" class="form-control" required>
                </div>
                
                <div class="mb-3">
                    <label>Kategori</label>
                    <select name="id_kategori" class="form-select" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($kategori as $kat)
                            <option value="{{ $kat->id_kategori }}">{{ $kat->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label>Harga (Rp)</label>
                    <input type="number" name="harga" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Stok Awal</label>
                    <input type="number" name="stok" class="form-control" value="100" min="0" required>
                    <small class="text-muted">Masukkan jumlah porsi yang tersedia.</small>
                </div>

                <div class="mb-3">
                    <label>Foto Makanan</label>
                    <input type="file" name="gambar_produk" class="form-control" accept="image/*" required>
                    <small class="text-muted">Format: JPG, PNG. Maks: 2MB</small>
                </div>

                <div class="mb-3">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3"></textarea>
                </div>

                <button type="submit" class="btn btn-success">Simpan Menu</button>
                <a href="{{ route('admin.produk.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection