<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailPesanan extends Model
{
    use HasFactory;

    protected $table = 'detail_pesanans';
    
    // Jika tabel detail tidak punya primary key 'id' auto increment,
    // atau menggunakan composite key, biasanya kita matikan timestamps
    // Tapi jika struktur standar, biarkan saja.
    
    protected $fillable = [
        'id_pesanan', 
        'id_produk', 
        'kuantitas', 
        'harga_satuan', 
        'subtotal'
    ];

    // Relasi ke Produk (Agar bisa ambil nama & gambar produk)
    public function produk()
    {
        return $this->belongsTo(Produk::class, 'id_produk');
    }

    // Relasi balik ke Pesanan (Opsional, tapi bagus ada)
    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class, 'id_pesanan');
    }
}