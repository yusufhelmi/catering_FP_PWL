<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_kategori';
    
    // $guarded = [] berarti semua kolom boleh diisi (kebalikan dari $fillable)
    protected $guarded = []; 

    // --- RELASI ---
    
    // Satu Kategori punya BANYAK Produk
    public function produks()
    {
        return $this->hasMany(Produk::class, 'id_kategori');
    }
}