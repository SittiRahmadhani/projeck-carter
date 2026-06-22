<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kategori Produk - Apotek Berva</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Roboto, sans-serif; background-color: #f4f6f9; }
        
        /* Navbar */
        .navbar { background-color: #009688; padding: 15px 20px; color: white; display: flex; align-items: center; gap: 15px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); flex-wrap: wrap; }
        .navbar a { color: white; text-decoration: none; font-weight: bold; }
        .navbar .brand { font-size: 16px; font-weight: 500; }
        .navbar .cart-link { margin-left: auto; }
        
        /* Container */
        .container { max-width: 1200px; margin: 30px auto; padding: 0 15px; }
        .section-title { font-size: 28px; color: #333; margin-bottom: 25px; font-weight: 700; }
        
        /* Grid Kategori - Desktop 3 kolom x 2 baris */
        .grid-kategori { 
            display: grid; 
            grid-template-columns: repeat(3, 1fr); 
            gap: 24px;
            max-height: 600px;
            overflow: hidden;
        }
        
        .card-kategori { 
            background: white; 
            border-radius: 12px; 
            overflow: hidden; 
            box-shadow: 0 2px 8px rgba(0,0,0,0.08); 
            transition: all 0.3s ease; 
            cursor: pointer;
            display: flex;
            flex-direction: column;
            height: 280px;
        }
        
        .card-kategori:hover { 
            transform: translateY(-5px); 
            box-shadow: 0 8px 20px rgba(0,152,136,0.15); 
        }
        
        .card-kategori-img { 
            width: 100%; 
            height: 180px; 
            background: linear-gradient(135deg, #009688 0%, #00796b 100%); 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            font-size: 60px; 
            color: white;
            overflow: hidden;
        }
        
        .card-kategori img { 
            width: 100%; 
            height: 100%; 
            object-fit: cover; 
        }
        
        .card-kategori-content { 
            padding: 20px; 
            flex-grow: 1; 
            display: flex; 
            flex-direction: column; 
            justify-content: space-between;
        }
        
        .card-kategori-name { 
            font-size: 18px; 
            font-weight: 600; 
            color: #333; 
            margin-bottom: 10px;
        }
        
        .card-kategori-count { 
            font-size: 13px; 
            color: #888; 
            margin-bottom: 12px;
        }
        
        .btn-lihat { 
            background-color: #009688; 
            color: white; 
            border: none; 
            padding: 10px 16px; 
            border-radius: 6px; 
            cursor: pointer; 
            font-weight: 500; 
            text-decoration: none; 
            display: inline-block; 
            transition: background-color 0.2s;
            font-size: 13px;
        }
        
        .btn-lihat:hover { 
            background-color: #00796b; 
        }
        
        /* Tablet: 2 kolom x 3 baris */
        @media(max-width: 1024px) {
            .grid-kategori { 
                grid-template-columns: repeat(2, 1fr); 
                gap: 20px;
                max-height: none;
            }
            .card-kategori { height: 260px; }
            .section-title { font-size: 24px; }
        }
        
        /* Smartphone: 1 kolom */
        @media(max-width: 640px) {
            .grid-kategori { 
                grid-template-columns: 1fr; 
                gap: 15px;
            }
            .card-kategori { height: 240px; }
            .card-kategori-img { height: 140px; font-size: 40px; }
            .card-kategori-content { padding: 15px; }
            .card-kategori-name { font-size: 16px; }
            .card-kategori-count { font-size: 12px; }
            .section-title { font-size: 20px; margin-bottom: 20px; }
            .navbar { padding: 12px 15px; }
            .navbar .brand { font-size: 14px; }
            .navbar a { font-size: 12px; }
            .container { margin: 20px auto; }
        }
        
        /* Ukuran sangat kecil */
        @media(max-width: 480px) {
            .navbar { gap: 10px; }
            .navbar .cart-link { width: 100%; margin-left: 0; margin-top: 8px; }
            .section-title { font-size: 18px; }
        }
    </style>
</head>
<body>
    
    <div class="navbar">
        <a href="/">⬅ Kembali ke Beranda</a>
        <div class="brand">Apotek Berva</div>
        <a href="{{ route('keranjang.index') }}" class="cart-link">🛒 Keranjang</a>
    </div>
    
    <div class="container">
        <h2 class="section-title">Kategori Produk</h2>
        
        <div class="grid-kategori">
            @forelse($daftarKategori as $kategori)
                <a href="{{ route('kategori.show', $kategori->id_kategori) }}" style="text-decoration: none;">
                    <div class="card-kategori">
                        <div class="card-kategori-img">
                            @if(!empty($kategori->foto_kategori))
                                <img src="{{ route('kategori.foto', $kategori->id_kategori) }}" alt="{{ $kategori->nama_kategori }}">
                            @else
                                <span>{{ strtoupper(substr($kategori->nama_kategori, 0, 1)) }}</span>
                            @endif
                        </div>
                        <div class="card-kategori-content">
                            <div>
                                <h3 class="card-kategori-name">{{ $kategori->nama_kategori }}</h3>
                                <p class="card-kategori-count">{{ $kategori->jumlah_produk ?? 0 }} Produk</p>
                            </div>
                            <button type="button" class="btn-lihat">Lihat Kategori →</button>
                        </div>
                    </div>
                </a>
            @empty
                <div style="grid-column: 1/-1; text-align: center; padding: 60px 20px; color: #888;">
                    <p style="font-size: 16px;">Belum ada kategori yang terdaftar.</p>
                </div>
            @endforelse
        </div>
    </div>

</body>
</html>
