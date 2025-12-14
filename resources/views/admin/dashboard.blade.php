@extends('admin.layout')

@section('content')
    <h2>Selamat Datang, Admin!</h2>
    <p>Ini adalah halaman utama untuk mengelola Katering Anda.</p>
    
    <div class="row mt-4">
        <div class="col-md-4">
            <div class="card text-white bg-primary mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total Kategori</h5>
                    <p class="card-text display-4">{{ \App\Models\Kategori::count() }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-success mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total Menu Makanan</h5>
                    <p class="card-text display-4">{{ \App\Models\Produk::count() }}</p>
                </div>
            </div>
        </div>
    </div>
@endsection