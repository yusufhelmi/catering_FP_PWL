@extends('admin.layout')

@section('content')
<h3>Daftar Pesanan Masuk</h3>

<div class="card mt-3">
    <div class="card-body">
        <table class="table table-bordered table-hover">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama Pemesan</th>
                    <th>Tanggal Pesan</th>
                    <th>Total Harga</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pesanan as $key => $p)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $p->user->nama_user ?? 'User Terhapus' }}</td>
                    <td>{{ \Carbon\Carbon::parse($p->tgl_pemesanan)->format('d M Y H:i') }}</td>
                    <td>Rp {{ number_format($p->total_harga, 0, ',', '.') }}</td>
                    <td>
                        @if($p->status_pesanan == 'pending')
                            <span class="badge bg-warning text-dark">Pending</span>
                        @elseif($p->status_pesanan == 'diproses')
                            <span class="badge bg-info text-dark">Diproses</span>
                        @elseif($p->status_pesanan == 'selesai')
                            <span class="badge bg-success">Selesai</span>
                        @else
                            <span class="badge bg-secondary">{{ $p->status_pesanan }}</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.pesanan.detail', $p->id_pesanan) }}" class="btn btn-primary btn-sm">Lihat Detail</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection