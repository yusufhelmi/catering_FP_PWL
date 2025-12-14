<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    use HasFactory;

    // Tentukan nama tabel jika tidak standar (opsional, tapi aman)
    protected $table = 'pesanans';
    
    // Tentukan Primary Key karena Anda pakai 'id_pesanan', bukan 'id'
    protected $primaryKey = 'id_pesanan';

    // Kolom yang boleh diisi
    protected $fillable = [
        'id_user', 
        'tgl_pemesanan', 
        'tgl_pengiriman', 
        'total_harga', 
        'alamat_pengiriman', 
        'status_pesanan'
    ];

    // --- RELASI 1: KE USER (Untuk memperbaiki "User Terhapus") ---
    public function user()
    {
        // belongsTo artinya: Pesanan ini "milik" satu User.
        // parameter kedua 'id_user' adalah nama kolom foreign key di tabel pesanans
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    // --- RELASI 2: KE DETAIL (Untuk memperbaiki Error RelationNotFound) ---
    public function detailPesanan()
    {
        // hasMany artinya: Satu Pesanan punya "banyak" item detail.
        return $this->hasMany(DetailPesanan::class, 'id_pesanan');
    }
}