<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Apotek Online</title>
    
    <!-- Bootstrap 5 CSS untuk Responsif -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        body { background-color: #f8fafc; font-family: 'Inter', 'Segoe UI', sans-serif; }
        .card { border-radius: 16px; transition: all 0.2s ease; border: none; }
        .btn { border-radius: 10px; padding: 0.6rem 1.2rem; font-weight: 600; }
        .btn-sm { padding: 0.4rem 0.8rem; border-radius: 8px; }
        
        /* Penyesuaian khusus untuk HP */
        @media (max-width: 576px) {
            .navbar-brand { font-size: 1.2rem; }
            .card-body { padding: 0.75rem; }
            h2.h4 { font-size: 1.4rem; }
        }
    </style>
</head>
<body>
    <!-- Navbar Responsif -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="/">
                <i class="fa-solid fa-staff-snake"></i> Apotek Berva
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navMenu">
                <!-- Form Pencarian -->
                <form action="/" method="GET" class="ms-lg-4 d-flex mt-3 mt-lg-0">
                    <input class="form-control me-2 border-0 bg-light" type="search" name="cari" 
                           placeholder="Cari nama obat..." value="{{ request('cari') }}" aria-label="Search">
                    <button class="btn btn-outline-primary border-0" type="submit"><i class="bi bi-search"></i></button>
                </form>
                <ul class="navbar-nav ms-auto text-center">
                    <li class="nav-item"><a class="nav-link {{ request()->is('/') ? 'active fw-bold' : '' }}" href="/">Beranda</a></li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('keranjang') ? 'active fw-bold' : '' }}" href="{{ route('keranjang.index') }}">
                            <i class="bi bi-cart"></i> Keranjang
                        </a>
                    </li>
                    @if(session()->has('id_user'))
                        <li class="nav-item"><a class="nav-link" href="{{ route('profil.show') }}">Profil</a></li>
                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-link nav-link border-0" style="text-decoration: none;">Keluar</button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item"><a class="nav-link" href="/#modal-auth">Login / Daftar</a></li>
                    @endif
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-4">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>