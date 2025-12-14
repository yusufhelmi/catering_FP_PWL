@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <h3 class="mb-4"><i class="fas fa-history me-2"></i>Riwayat Pesanan Anda</h3>
            
            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="p-3">No</th>
                                <th class="p-3">Tanggal Pesan</th>
                                <th class="p-3">Status</th>
                                <th class="p-3">Total Harga</th>
                                <th class="p-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pesanans as $key => $pesanan)
                            <tr>
                                <td class="p-3">{{ $key+1 }}</td>
                                <td class="p-3">{{ \Carbon\Carbon::parse($pesanan->tgl_pemesanan)->format('d M Y') }}</td>
                                <td class="p-3">
                                    @if($pesanan->status_pesanan == 'pending')
                                        <span class="badge bg-warning text-dark">Menunggu Konfirmasi</span>
                                    @else
                                        <span class="badge bg-success">Diproses</span>
                                    @endif
                                </td>
                                <td class="p-3 fw-bold">Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</td>
                                <td class="p-3">
                                    <a href="{{ route('pesan.detail', $pesanan->id_pesanan) }}" class="btn btn-primary btn-sm">
                                        <i class="fas fa-eye"></i> Detail
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    
                    @if($pesanans->isEmpty())
                        <div class="text-center p-5">
                            <h4 class="text-muted">Belum ada pesanan</h4>
                            <a href="{{ route('home') }}" class="btn btn-primary mt-3">Pesan Sekarang</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection