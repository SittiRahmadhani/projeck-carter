<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Apotek</title>
    
    <!-- Fonts & FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background-color: #f8fafc; color: #334155; }

        /* Navbar Hijau Atas Penuh */
        .admin-navbar {
            background-color: #009688; /* Warna hijau sesuai gambar */
            color: white;
            padding: 15px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .nav-titles h1 { font-size: 1.2rem; font-weight: 600; }
        .nav-titles p { font-size: 0.8rem; opacity: 0.8; }
        .btn-kembali {
            background-color: rgba(255, 255, 255, 0.2);
            color: white;
            border: 1px solid rgba(255,255,255,0.4);
            padding: 6px 16px;
            border-radius: 4px;
            font-size: 0.8rem;
            cursor: pointer;
            text-decoration: none;
        }

        /* Sub-Navigasi Tab Menu */
        .tab-navigation {
            background: white;
            padding: 0 5%;
            display: flex;
            gap: 30px;
            border-bottom: 1px solid #e2e8f0;
        }
        .tab-item {
            padding: 15px 0;
            font-size: 0.85rem;
            font-weight: 500;
            color: #64748b;
            text-decoration: none;
            cursor: pointer;
        }
        .tab-item.active {
            color: #009688;
            border-bottom: 2px solid #009688;
        }

        /* Kontainer Konten Utama */
        .container { max-width: 90%; margin: 30px auto; }
        .table-wrap { overflow-x: auto; }
        @media (max-width: 768px) {
            .admin-navbar { padding: 12px 4%; }
            .tab-navigation { padding: 0 4%; gap: 18px; overflow-x: auto; }
            .tab-item { white-space: nowrap; }
            .container { max-width: 94%; margin: 18px auto; }
            .dashboard-content > div:nth-child(2) { grid-template-columns: 1fr !important; gap: 12px !important; }
            .dashboard-content > div:nth-child(3) { grid-template-columns: 1fr !important; gap: 12px !important; }
        }
    </style>
</head>
<body>

    <!-- Header / Navbar Hijau Atas -->
    <nav class="admin-navbar">
        <div class="nav-titles">
            <h1>Admin Panel</h1>
            <p>Kelola produk dan pesanan</p>
        </div>
        <a href="/" class="btn-kembali">Kembali</a>
    </nav>

    <!-- Menu Tab Navigasi Bawah Navbar -->
    <div class="tab-navigation">
        <a href="{{ route('admin.dashboard') }}" class="tab-item {{ request()->is('admin') ? 'active' : '' }}">Dashboard</a>
        <a href="{{ route('admin.obat') }}" class="tab-item {{ request()->is('produk') ? 'active' : '' }}">Produk</a>
        <a href="{{ route('admin.pesanan') }}" class="tab-item {{ request()->is('pesanan') ? 'active' : '' }}">Pesanan</a>
        <a href="{{ route('admin.stok') }}" class="tab-item {{ request()->is('stok*') ? 'active' : '' }}">Stok</a>
    </div>

    <!-- Tempat Masuk Isi Halaman Anak -->
    <div class="container">
        
        @yield('content')
    </div>

</body>
</html>
