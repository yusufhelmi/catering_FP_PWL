<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('pesanans', function (Blueprint $table) {
        $table->id('id_pesanan');
        $table->unsignedBigInteger('id_user');

        // --- TAMBAHKAN BARIS INI ---
        $table->dateTime('tgl_pemesanan'); 
        // ---------------------------

        $table->date('tgl_pengiriman');
        $table->string('status_pesanan');
        $table->integer('total_harga');
        $table->text('alamat_pengiriman');
        $table->timestamps();

        // Foreign key (jika ada)
        $table->foreign('id_user')->references('id_user')->on('users');
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pesanans');
    }
};
