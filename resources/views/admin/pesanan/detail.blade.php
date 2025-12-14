@extends('admin.layout')

@section('content')
<h3>Detail Pesanan #{{ $pesanan->id_pesanan }}</h3>

<div class="row mt-3">
    <div class="col-md-8">
        <div class="card mb-3">
            <div class="card-header bg-primary text-white">Item Pesanan</div>
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Harga</th>
                            <th>Qty</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pesanan->detailPesanan as $detail)
                        <tr>
                            <td>{{ $detail->produk->nama_produk ?? 'Produk dihapus' }}</td>
                            <td>Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</td>
                            <td>{{ $detail->kuantitas }}</td>
                            <td class="fw-bold">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" class="text-end fw-bold">Total Bayar:</td>
                            <td class="fw-bold fs-5">Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-dark text-white">Info Pengiriman</div>
            <div class="card-body">
                <p><strong>Nama:</strong> {{ $pesanan->user->nama_user ?? '-' }}</p>
                <p><strong>Alamat:</strong> {{ $pesanan->alamat_pengiriman }}</p>
                <p><strong>Tgl Kirim:</strong> {{ $pesanan->tgl_pengiriman }}</p>
                <hr>
                
                <form action="{{ route('admin.pesanan.update', $pesanan->id_pesanan) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="fw-bold">Update Status:</label>
                        <select name="status_pesanan" class="form-select mt-2">
                            <option value="pending" {{ $pesanan->status_pesanan == 'pending' ? 'selected' : '' }}>Pending (Menunggu)</option>
                            <option value="diproses" {{ $pesanan->status_pesanan == 'diproses' ? 'selected' : '' }}>Diproses (Sedang Masak)</option>
                            <option value="dikirim" {{ $pesanan->status_pesanan == 'dikirim' ? 'selected' : '' }}>Dikirim (Sedang Diantar)</option>
                            <option value="selesai" {{ $pesanan->status_pesanan == 'selesai' ? 'selected' : '' }}>Selesai</option>
                            <option value="batal" {{ $pesanan->status_pesanan == 'batal' ? 'selected' : '' }}>Batalkan Pesanan</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-success w-100">Update Status</button>
                </form>

                <a href="{{ route('admin.pesanan.index') }}" class="btn btn-secondary w-100 mt-2">Kembali</a>
            </div>
        </div>
    </div>
</div>
@endsection