<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\Pesanan;
use App\Models\DetailPesanan; // KITA PAKAI MODEL BARU
use App\Models\User; // Tambahan untuk keamanan
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PesanController extends Controller
{
    public function index($id)
    {
        $produk = Produk::where('id_produk', $id)->first();
        return view('pesan.index', compact('produk'));
    }

    public function pesanan(Request $request, $id)
    {
        // 1. Cek Login
        if (!Auth::check()) {
            return redirect('login')->with('error', 'Silakan login terlebih dahulu');
        }

        // 2. Ambil Jumlah Pesanan
        $qty_input = $request->jumlah_pesanan ?? $request->jumlah;

        // Validasi Input
        if (empty($qty_input) || $qty_input < 1) {
            return redirect()->back()->with('error', 'Jumlah pesanan tidak boleh kosong!');
        }

        $produk = Produk::where('id_produk', $id)->first();

        // 3. HITUNG TOTAL & TANGGAL
        $total_harga = $produk->harga * $qty_input;
        $tanggal = Carbon::now();

        // 4. SIMPAN KE TABEL PESANANS
        // Pastikan 'id_user' sesuai dengan kolom di database
        $pesanan = Pesanan::create([
            'id_user' => Auth::id(), // Ini otomatis ambil ID user yang login
            'tgl_pemesanan' => $tanggal,
            'tgl_pengiriman' => $request->tgl_pengiriman ?? Carbon::now()->addDays(1),
            'status_pesanan' => 'pending',
            'total_harga' => $total_harga,
            'alamat_pengiriman' => $request->alamat_pengiriman ?? Auth::user()->alamat ?? '-',
        ]);

        // 5. SIMPAN KE TABEL DETAIL_PESANANS (TABEL BARU)
        DetailPesanan::create([
            'id_pesanan' => $pesanan->id_pesanan, // Mengambil ID dari pesanan yg baru dibuat
            'id_produk' => $produk->id_produk,
            'kuantitas' => $qty_input,
            'harga_satuan' => $produk->harga,
            'subtotal' => $total_harga
        ]);

        // 6. Redirect ke Riwayat
        return redirect('riwayat-pesanan')->with('success', 'Pesanan berhasil dibuat!');
    }

    public function riwayat()
    {
        if (!Auth::check()) return redirect('login');
        
        // Mengambil pesanan milik user yang sedang login
        $pesanans = Pesanan::where('id_user', Auth::id())
                            ->orderBy('created_at', 'desc')
                            ->get();
                            
        return view('pesan.riwayat', compact('pesanans'));
    }

    public function detail($id)
    {
        if (!Auth::check()) return redirect('login');

        // Mengambil pesanan spesifik beserta detail produknya
        // Menggunakan "with" agar lebih efisien (Eager Loading)
        $pesanan = Pesanan::with(['detailPesanan.produk', 'user'])
                            ->where('id_pesanan', $id)
                            ->first();

        // Keamanan: Cek apakah pesanan ini milik user yang login?
        if ($pesanan->id_user != Auth::id() && Auth::user()->role != 'admin') {
             return redirect('riwayat-pesanan')->with('error', 'Anda tidak berhak melihat pesanan ini.');
        }

        return view('pesan.detail', compact('pesanan'));
    }
}