<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Menu - Catering Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        .hero-section {
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://source.unsplash.com/1600x900/?catering,food');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 80px 0;
            text-align: center;
            margin-bottom: 30px;
        }
        .card-img-top {
            height: 200px;
            object-fit: cover;
        }
    </style>
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">🍽️ Catering Pro</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('home') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        {{-- UPDATE: Link Riwayat sudah aktif --}}
                        <a class="nav-link" href="{{ route('riwayat') }}">Riwayat Pesanan</a>
                    </li>
                    <li class="nav-item ms-2">
                        <a href="{{ route('logout') }}" class="btn btn-outline-danger btn-sm mt-1">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="hero-section">
        <div class="container">
            <h1 class="display-4 fw-bold">Nikmati Hidangan Terbaik</h1>
            <p class="lead">Pesan katering untuk acara spesialmu dengan mudah dan cepat.</p>
        </div>
    </div>

    <div class="container mb-5">
        <h3 class="mb-4 border-bottom pb-2">📋 Daftar Menu Tersedia</h3>

        @if($produk->isEmpty())
            <div class="alert alert-info text-center">
                Belum ada menu yang tersedia saat ini. Silakan cek lagi nanti.
            </div>
        @else
            <div class="row">
                @foreach($produk as $item)
                <div class="col-md-3 col-sm-6 mb-4">
                    <div class="card h-100 shadow-sm border-0">
                        @if($item->gambar_produk)
                            <img src="{{ asset('storage/' . $item->gambar_produk) }}" class="card-img-top" alt="{{ $item->nama_produk }}">
                        @else
                            <img src="https://via.placeholder.com/300x200?text=No+Image" class="card-img-top" alt="No Image">
                        @endif

                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">{{ $item->nama_produk }}</h5>
                            <p class="text-muted small mb-1">{{ $item->kategori->nama_kategori }}</p>
                            <p class="card-text text-truncate">{{ $item->deskripsi }}</p>
                            
                            <div class="mt-auto">
                                <h5 class="text-primary fw-bold mb-3">Rp {{ number_format($item->harga, 0, ',', '.') }}</h5>
                                <div class="d-grid">
                                    {{-- UPDATE: Tombol sekarang mengarah ke form pemesanan --}}
                                    <a href="{{ route('pesan.index', $item->id_produk) }}" class="btn btn-success">
                                        <i class="fas fa-shopping-cart"></i> Pesan Sekarang
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    </div>

    <footer class="bg-dark text-white text-center p-3 mt-5">
        <p class="mb-0">&copy; 2025 Catering Pro - Kelompok SI06.03</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>