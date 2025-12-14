@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow border-0">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="fas fa-clipboard-list me-2"></i>Form Pemesanan</h4>
                </div>
                <div class="card-body p-4">
                    <div class="row mb-4 align-items-center">
                        <div class="col-md-4 text-center">
                            @if($produk->gambar_produk)
                                <img src="{{ asset('storage/' . $produk->gambar_produk) }}" class="img-fluid rounded shadow-sm" style="max-height: 150px; object-fit: cover;">
                            @else
                                <img src="https://via.placeholder.com/300x200" class="img-fluid rounded">
                            @endif
                        </div>
                        <div class="col-md-8">
                            <h3 class="fw-bold">{{ $produk->nama_produk }}</h3>
                            <h4 class="text-success fw-bold">Rp {{ number_format($produk->harga, 0, ',', '.') }} <span class="text-muted fs-6 text-dark fw-normal">/ porsi</span></h4>
                            <p class="text-muted">{{ $produk->deskripsi }}</p>
                        </div>
                    </div>

                    <hr>

                    <form action="{{ route('pesan.store', $produk->id_produk) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-bold">Jumlah Pesanan (Porsi)</label>
                            <input type="number" name="jumlah_pesanan" class="form-control" min="1" value="1" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Tanggal Pengiriman (Acara)</label>
                            <input type="date" name="tgl_pengiriman" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Alamat Lengkap Pengiriman</label>
                            <textarea name="alamat_pengiriman" class="form-control" rows="3" required placeholder="Nama Jalan, Nomor Rumah, RT/RW, Patokan..."></textarea>
                        </div>

                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" class="btn btn-success btn-lg">
                                <i class="fas fa-check-circle me-1"></i> Konfirmasi Pesanan
                            </button>
                            <a href="{{ route('home') }}" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection