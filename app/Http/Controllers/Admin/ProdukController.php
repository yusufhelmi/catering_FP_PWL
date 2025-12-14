<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    public function index()
    {
        $produk = Produk::with('kategori')->latest()->get();
        return view('admin.produk.index', compact('produk'));
    }

    public function create()
    {
        $kategori = Kategori::all();
        return view('admin.produk.create', compact('kategori'));
    }

    public function store(Request $request)
    {
        // 1. Validasi Input (Termasuk Stok)
        $request->validate([
            'nama_produk' => 'required',
            'id_kategori' => 'required',
            'harga'       => 'required|numeric',
            'stok'        => 'required|integer|min:0', // Tambahan validasi stok
            'deskripsi'   => 'required',
            'gambar_produk' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // 2. Proses Upload Gambar
        $gambarPath = null;
        if ($request->hasFile('gambar_produk')) {
            $gambarPath = $request->file('gambar_produk')->store('img_produk', 'public');
        }

        // 3. Simpan ke Database
        Produk::create([
            'nama_produk'   => $request->nama_produk,
            'id_kategori'   => $request->id_kategori,
            'harga'         => $request->harga,
            'stok'          => $request->stok, // Simpan stok
            'deskripsi'     => $request->deskripsi,
            'status_produk' => 'aktif', // Default aktif saat pertama buat
            'gambar_produk' => $gambarPath
        ]);

        return redirect()->route('admin.produk.index')->with('success', 'Menu berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $produk = Produk::findOrFail($id);
        $kategori = Kategori::all();
        return view('admin.produk.edit', compact('produk', 'kategori'));
    }

    public function update(Request $request, $id)
    {
        // 1. Validasi Update (Wajib ada agar tidak error NULL)
        $request->validate([
            'nama_produk'   => 'required',
            'id_kategori'   => 'required',
            'harga'         => 'required|numeric',
            'stok'          => 'required|integer', // Admin bisa edit stok
            'deskripsi'     => 'required',
            'status_produk' => 'required', // <--- PENTING: Mencegah error status NULL
            'gambar_produk' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Nullable: tidak wajib upload ulang
        ]);

        $produk = Produk::findOrFail($id);
        
        // 2. Cek Gambar Baru
        if ($request->hasFile('gambar_produk')) {
            // Hapus gambar lama jika ada
            if ($produk->gambar_produk) {
                Storage::disk('public')->delete($produk->gambar_produk);
            }
            // Upload gambar baru
            $gambarPath = $request->file('gambar_produk')->store('img_produk', 'public');
        } else {
            // Jika tidak upload baru, pakai gambar lama
            $gambarPath = $produk->gambar_produk;
        }

        // 3. Update Data (Pakai method update agar lebih ringkas)
        $produk->update([
            'nama_produk'   => $request->nama_produk,
            'id_kategori'   => $request->id_kategori,
            'harga'         => $request->harga,
            'stok'          => $request->stok, // Update stok
            'deskripsi'     => $request->deskripsi,
            'status_produk' => $request->status_produk, // Update status dari dropdown
            'gambar_produk' => $gambarPath,
        ]);

        return redirect()->route('admin.produk.index')->with('success', 'Menu berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $produk = Produk::findOrFail($id);
        if ($produk->gambar_produk) {
            Storage::disk('public')->delete($produk->gambar_produk);
        }
        $produk->delete();

        return redirect()->route('admin.produk.index')->with('success', 'Menu dihapus!');
    }
}