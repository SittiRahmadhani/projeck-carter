<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - Apotek Berva</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Roboto, sans-serif; background-color: #f4f6f9; }
        
        /* Navbar */
        .navbar { background-color: #009688; padding: 15px 20px; color: white; display: flex; align-items: center; gap: 15px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); flex-wrap: wrap; }
        .navbar a { color: white; text-decoration: none; font-weight: bold; font-size: 14px; }
        .navbar .brand { font-size: 16px; font-weight: 500; }
        .navbar .search-box { margin-left: auto; flex: 1; min-width: 200px; max-width: 400px; }
        .navbar input { width: 100%; padding: 8px 12px; border: none; border-radius: 4px; }
        .navbar button { padding: 8px 12px; background-color: #00796b; color: white; border: none; border-radius: 4px; cursor: pointer; margin-left: 8px; }
        .navbar button:hover { background-color: #004d47; }
        .navbar-links { display: flex; gap: 15px; margin-left: auto; flex-wrap: wrap; }
        .navbar-links a { font-size: 13px; }
        
        /* Container */
        .container { max-width: 1200px; margin: 30px auto; padding: 0 15px; }
        .section-title { font-size: 28px; color: #333; margin-bottom: 25px; font-weight: 700; }
        
        /* Grid Produk - Desktop 5 kolom */
        .grid-produk { 
            display: grid; 
            grid-template-columns: repeat(5, 1fr); 
            gap: 20px;
        }
        
        .card-produk { 
            background: white; 
            border: 1px solid #e0e0e0; 
            border-radius: 8px; 
            padding: 15px; 
            text-align: center; 
            box-shadow: 0 2px 4px rgba(0,0,0,0.02); 
            transition: all 0.3s ease; 
            display: flex;
            flex-direction: column;
            height: 100%;
        }
        
        .card-produk:hover { 
            transform: translateY(-5px); 
            box-shadow: 0 8px 16px rgba(0,152,136,0.12); 
        }
        
        .foto-produk { 
            width: 100%; 
            height: 130px; 
            object-fit: cover; 
            border-radius: 6px; 
            background: #f0f2f5;
            margin-bottom: 10px;
        }
        
        .card-produk h3 { 
            font-size: 15px; 
            margin: 8px 0 6px; 
            color: #333; 
            height: 40px; 
            overflow: hidden; 
            display: -webkit-box; 
            -webkit-line-clamp: 2; 
            -webkit-box-orient: vertical; 
            flex-grow: 1;
        }
        
        .promo-badge { 
            background: #ffedd5; 
            color: #ea580c; 
            padding: 3px 8px; 
            border-radius: 999px; 
            font-size: 12px; 
            font-weight: 700; 
            margin-bottom: 8px;
        }
        
        .harga-lama { 
            color: #94a3b8; 
            text-decoration: line-through; 
            margin: 0; 
            font-size: 13px;
        }
        
        .card-produk .harga { 
            color: #009688; 
            font-weight: bold; 
            font-size: 16px; 
            margin: 8px 0 12px;
        }
        
        .card-produk .stok { 
            font-size: 12px; 
            color: #777; 
            margin-bottom: 15px;
        }
        
        .btn-beli { 
            background-color: #009688; 
            color: white; 
            border: none; 
            padding: 10px; 
            border-radius: 6px; 
            cursor: pointer; 
            width: 100%; 
            font-weight: 500; 
            transition: background-color 0.2s;
            font-size: 13px;
            margin-top: auto;
        }
        
        .btn-beli:hover { 
            background-color: #00796b; 
        }
        
        .pesan-kosong { 
            text-align: center; 
            grid-column: 1/-1; 
            color: #888; 
            padding: 60px 20px; 
            font-size: 16px; 
        }
        
        /* Tablet: 3 kolom */
        @media(max-width: 1024px) {
            .grid-produk { grid-template-columns: repeat(3, 1fr); gap: 18px; }
            .card-produk { padding: 12px; }
            .foto-produk { height: 110px; }
            .navbar .search-box { min-width: 150px; max-width: 250px; }
        }
        
        /* Smartphone: 2 kolom */
        @media(max-width: 640px) {
            .grid-produk { grid-template-columns: repeat(2, 1fr); gap: 12px; }
            .card-produk { padding: 10px; }
            .card-produk h3 { font-size: 13px; height: 36px; }
            .card-produk .harga { font-size: 14px; }
            .card-produk .stok { font-size: 11px; }
            .foto-produk { height: 100px; }
            .btn-beli { padding: 8px; font-size: 12px; }
            .navbar { padding: 12px 15px; }
            .navbar .brand { font-size: 14px; }
            .navbar a { font-size: 11px; }
            .navbar .search-box { display: none; }
            .navbar-links { margin-left: 0; }
            .section-title { font-size: 20px; margin-bottom: 18px; }
            .container { margin: 20px auto; }
        }
        
        /* Ukuran sangat kecil (HP kecil) */
        @media(max-width: 480px) {
            .navbar { gap: 10px; }
            .navbar .brand { font-size: 13px; }
            .section-title { font-size: 18px; }
            .grid-produk { gap: 10px; }
        }
    </style>
</head>
<body>
    
    <div class="navbar">
        <a href="/">🏥 Apotek Berva</a>
        <form action="/" method="GET" class="search-box">
            <input type="search" name="cari" placeholder="Cari nama obat..." value="{{ request('cari') }}">
            <button type="submit">🔍</button>
        </form>
        <div class="navbar-links">
            <a href="/">Beranda</a>
            <a href="{{ route('keranjang.index') }}">🛒 Keranjang</a>
            @if(session()->has('id_user'))
                <a href="{{ route('profil.show') }}">Profil</a>
                <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" style="background: none; border: none; color: white; cursor: pointer; font-size: 13px; text-decoration: underline;">Keluar</button>
                </form>
            @else
                <a href="/#modal-auth">Login / Daftar</a>
            @endif
        </div>
    </div>
    
    <div class="container">
        <h2 class="section-title">Produk Obat</h2>
        
        <div class="grid-produk">
            @forelse($daftarObat as $item)
                @php
                    $diskonPersen = (int) ($item->diskon_persen ?? 0);
                    $promoAktif = !empty($item->promo_aktif) && $diskonPersen > 0;
                    $hargaPromo = $promoAktif
                        ? max(0, $item->harga_obat - ($item->harga_obat * $diskonPersen / 100))
                        : $item->harga_obat;
                @endphp
                <div class="card-produk">
                    @if(!empty($item->foto_obat))
                        <img class="foto-produk" src="{{ route('produk.foto', $item->id_obat) }}" alt="{{ $item->nama_obat }}">
                    @else
                        <div style="width: 100%; height: 130px; background-color: #f0f2f5; border-radius: 6px; display: flex; align-items: center; justify-content: center; color: #b0b0b0; font-size: 13px; margin-bottom: 10px;">
                            💊 Foto Obat
                        </div>
                    @endif
                    <h3>{{ $item->nama_obat }}</h3>
                    @if($promoAktif)
                        <div class="promo-badge">Promo {{ $diskonPersen }}%</div>
                        <p class="harga-lama">Rp {{ number_format($item->harga_obat, 0, ',', '.') }}</p>
                        <p class="harga">Rp {{ number_format($hargaPromo, 0, ',', '.') }}</p>
                    @else
                        <p class="harga">Rp {{ number_format($item->harga_obat, 0, ',', '.') }}</p>
                    @endif
                    <p class="stok">Sisa Stok: {{ $item->stok }}</p>
                    <form action="{{ route('keranjang.tambah', $item->id_obat) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn-beli">Tambah ke Keranjang</button>
                    </form>
                </div>
            @empty
                <div class="pesan-kosong">
                    <p>Belum ada produk obat yang terdaftar.</p>
                </div>
            @endforelse
        </div>
    </div>

</body>
</html>
