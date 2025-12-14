<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItemOrder extends Model
{
    use HasFactory;

    protected $table = 'item_orders';

    protected $fillable = [
        'id_pesanan',
        'id_produk',
        'kuantitas',
        'harga_satuan',
        'subtotal'
    ];

    // BARIS $guarded SAYA HAPUS AGAR TIDAK KONFLIK
    
    public function produk()
    {
        return $this->belongsTo(Produk::class, 'id_produk');
    }
}