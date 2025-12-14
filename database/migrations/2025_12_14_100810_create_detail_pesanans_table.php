<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Pastikan nama tabelnya 'detail_pesanans'
        Schema::create('detail_pesanans', function (Blueprint $table) {
            $table->id(); 
            
            // Kolom penghubung ke tabel Pesanan
            // Pastikan tipe datanya sama dengan id di tabel pesanans (biasanya bigInteger)
            $table->foreignId('id_pesanan'); 
            
            // Kolom penghubung ke tabel Produk
            $table->foreignId('id_produk');
            
            $table->integer('kuantitas');
            $table->decimal('harga_satuan', 10, 2);
            $table->decimal('subtotal', 10, 2);
            
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('detail_pesanans');
    }
};