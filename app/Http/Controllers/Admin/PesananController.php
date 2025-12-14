<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use Illuminate\Http\Request;

class PesananController extends Controller
{
    public function index()
    {
        // Ambil semua pesanan, urutkan dari yang terbaru
        // Kita gunakan 'with' user agar nama pemesan muncul
        $pesanan = Pesanan::with('user')->orderBy('created_at', 'desc')->get();
        return view('admin.pesanan.index', compact('pesanan'));
    }

    public function detail($id)
    {
        // Ambil detail pesanan beserta item-nya
        $pesanan = Pesanan::with(['user', 'detailPesanan.produk'])->findOrFail($id);
        return view('admin.pesanan.detail', compact('pesanan'));
    }

    public function updateStatus(Request $request, $id)
    {
        $pesanan = Pesanan::findOrFail($id);
        
        // Update status sesuai pilihan admin
        $pesanan->status_pesanan = $request->status_pesanan;
        $pesanan->save();

        return redirect()->route('admin.pesanan.detail', $id)->with('success', 'Status pesanan berhasil diperbarui!');
    }
}