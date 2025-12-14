<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk; // Import model Produk

class HomeController extends Controller
{
    public function index()
    {
        // Ambil semua produk yang statusnya 'aktif'
        // Kita juga ambil relasi kategori agar bisa menampilkan jenis makanannya
        $produk = Produk::with('kategori')
                    ->where('status_produk', 'aktif')
                    ->get();

        return view('home', compact('produk'));
    }
}