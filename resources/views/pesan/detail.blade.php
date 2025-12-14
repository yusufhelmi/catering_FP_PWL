@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h4 class="mb-0">Detail Pesanan #{{ $pesanan->id_pesanan }}</h4>
                </div>
                <div class="card-body">
                    <div class="alert alert-info d-flex justify-content-between align-items-center">
                        <div>
                            Status: <span class="fw-bold text-uppercase">{{ $pesanan->status_pesanan }}</span>
                        </div>
                        <div>
                            Tanggal Pengiriman: <strong>{{ \Carbon\Carbon::parse($pesanan->tgl_pengiriman)->format('d M Y') }}</strong>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="text-muted small">Alamat Pengiriman:</label>
                        <p class="fw-bold mb-0">{{ $pesanan->alamat_pengiriman }}</p>
                    </div>

                    <hr>

                    <h5 class="mb-3">Item yang Dipesan:</h5>

                    @foreach($pesanan->detailPesanan as $detail)
                    <div class="d-flex align-items-center mb-3 pb-3 border-bottom">
                        <div class="me-3">
                            @if($detail->produk && $detail->produk->gambar_produk)
                            <img src="{{ asset('storage/' . $detail->produk->gambar_produk) }}"
                                alt="Produk"
                                class="rounded"
                                style="width: 80px; height: 80px; object-fit: cover;">
                            @else
                            <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                style="width: 80px; height: 80px;">
                                <span class="small text-muted">No Image</span>
                            </div>
                            @endif
                        </div>

                        <div class="flex-grow-1">
                            <h6 class="mb-1 fw-bold">
                                {{ $detail->produk->nama_produk ?? 'Produk Dihapus' }}
                            </h6>
                            <p class="mb-0 text-muted small">
                                {{ $detail->kuantitas }} porsi x Rp {{ number_format($detail->harga_satuan) }}
                            </p>
                        </div>

                        <div class="text-end fw-bold text-success">
                            Rp {{ number_format($detail->subtotal) }}
                        </div>
                    </div>
                    @endforeach

                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <h5 class="mb-0 text-muted">Total Pembayaran</h5>
                        <h3 class="fw-bold text-primary mb-0">Rp {{ number_format($pesanan->total_harga) }}</h3>
                    </div>

                    <div class="mt-4 text-end">
                        <a href="{{ url('riwayat-pesanan') }}" class="btn btn-secondary">Kembali</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection