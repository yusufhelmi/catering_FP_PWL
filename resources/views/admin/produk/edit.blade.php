@extends('admin.layout')

@section('content')
<h3>Edit Menu</h3>
<div class="card mt-3" style="max-width: 600px">
    <div class="card-body">
        <form action="{{ route('admin.produk.update', $produk->id_produk) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Nama Menu</label>
                <input type="text" name="nama_produk" class="form-control" value="{{ $produk->nama_produk }}" required>
            </div>

            <div class="mb-3">
                <label>Kategori</label>
                <select name="id_kategori" class="form-select" required>
                    @foreach($kategori as $kat)
                    <option value="{{ $kat->id_kategori }}" {{ $produk->id_kategori == $kat->id_kategori ? 'selected' : '' }}>
                        {{ $kat->nama_kategori }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Harga (Rp)</label>
                <input type="number" name="harga" class="form-control" value="{{ $produk->harga }}" required>
            </div>

            <div class="mb-3">
                <label>Stok Tersedia</label>
                <input type="number" name="stok" class="form-control" value="{{ old('stok', $produk->stok) }}" required>
            </div>

            <div class="mb-3">
                <label>Foto Makanan (Biarkan kosong jika tidak diganti)</label>
                @if($produk->gambar_produk)
                <div class="mb-2">
                    <img src="{{ asset('storage/' . $produk->gambar_produk) }}" width="100" class="img-thumbnail">
                </div>
                @endif
                <input type="file" name="gambar_produk" class="form-control" accept="image/*">
            </div>

            <div class="mb-3">
                <label>Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="3">{{ $produk->deskripsi }}</textarea>
            </div>

            <div class="mb-3">
                <label for="status_produk" class="form-label">Status Produk</label>
                <select name="status_produk" id="status_produk" class="form-control">
                    <option value="aktif" {{ $produk->status_produk == 'aktif' ? 'selected' : '' }}>Aktif (Tersedia)</option>
                    <option value="habis" {{ $produk->status_produk == 'habis' ? 'selected' : '' }}>Habis (Tidak Tampil)</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Update Menu</button>
            <a href="{{ route('admin.produk.index') }}" class="btn btn-secondary">Batal</a>
            
        </form>
    </div>
</div>
@endsection