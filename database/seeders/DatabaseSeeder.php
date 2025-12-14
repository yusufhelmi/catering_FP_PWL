<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Kategori;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Buat Akun ADMIN
        User::create([
            'nama_user' => 'Administrator',
            'email'     => 'admin@cater.com',
            'password'  => Hash::make('admin123'), // Password akan di-enkripsi
            'role'      => 'admin',
            'no_hp'     => '081299999999',
        ]);

        // 2. Buat Akun CUSTOMER (Untuk tes belanja nanti)
        User::create([
            'nama_user' => 'Budi Santoso',
            'email'     => 'budi@gmail.com',
            'password'  => Hash::make('12345678'),
            'role'      => 'customer',
            'no_hp'     => '081288888888',
        ]);
        
        // 3. Buat Kategori Menu Dasar
        Kategori::create(['nama_kategori' => 'Nasi Box', 'nama_link' => 'nasi-box']);
        Kategori::create(['nama_kategori' => 'Prasmanan', 'nama_link' => 'prasmanan']);
        Kategori::create(['nama_kategori' => 'Minuman', 'nama_link' => 'minuman']);
    }
}