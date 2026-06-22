<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kategori {{ ucfirst($nama_kategori) }} - Apotek Berva</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Roboto, sans-serif; background-color: #f4f6f9; }
        
        /* Navbar */
        .navbar { background-color: #009688; padding: 15px 20px; color: white; display: flex; align-items: center; gap: 15px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); flex-wrap: wrap; }
        .navbar a { color: white; text-decoration: none; font-weight: bold; font-size: 14px; }
        .navbar-separator { font-weight: 300; }
        
        /* Container */
        .container { max-width: 1200px; margin: 30px auto; padding: 0 15px; }
        .judul-kategori { font-size: 24px; color: #333; margin-bottom: 20px; font-weight: 600; text-transform: capitalize; }
        
        /* Grid Produk - Desktop 5 kolom */
        .grid-produk { display: grid; grid-template-columns: repeat(5, 1fr); gap: 20px; }
        .card-produk { background: white; border: 1px solid #e0e0e0; border-radius: 8px; padding: 15px; text-align: center; box-shadow: 0 2px 4px rgba(0,0,0,0.02); transition: transform 0.2s, box-shadow 0.2s; }
        .card-produk:hover { transform: translateY(-3px); box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        .card-produk h3 { font-size: 15px; margin: 12px 0 6px; color: #333; height: 40px; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; }
        .card-produk .harga { color: #009688; font-weight: bold; font-size: 16px; margin-bottom: 12px; }
        .card-produk .stok { font-size: 12px; color: #777; margin-bottom: 15px; }
        .foto-produk { width: 100%; height: 130px; object-fit: cover; border-radius: 6px; background: #f0f2f5; }
        .btn-beli { background-color: #009688; color: white; border: none; padding: 10px; border-radius: 6px; cursor: pointer; width: 100%; font-weight: 500; transition: background-color 0.2s; }
        .btn-beli:hover { background-color: #00796b; }
        .pesan-kosong { text-align: center; grid-column: 1/-1; color: #888; padding: 60px 20px; font-size: 16px; }
        
        /* Tablet: 3 kolom */
        @media(max-width: 1024px) {
            .grid-produk { grid-template-columns: repeat(3, 1fr); gap: 18px; }
            .card-produk { padding: 12px; }
        }
        
        /* Smartphone: 2 kolom */
        @media(max-width: 640px) {
            .grid-produk { grid-template-columns: repeat(2, 1fr); gap: 12px; }
            .card-produk { padding: 10px; }
            .card-produk h3 { font-size: 13px; height: 36px; }
            .card-produk .harga { font-size: 14px; }
            .card-produk .stok { font-size: 11px; }
            .foto-produk { height: 100px; }
            .btn-beli { padding: 8px; font-size: 13px; }
            .navbar { padding: 12px 15px; font-size: 12px; }
            .judul-kategori { font-size: 18px; margin-bottom: 15px; }
        }
        
        /* Ukuran sangat kecil (HP kecil) */
        @media(max-width: 480px) {
            .navbar-separator { display: none; }
            .navbar { gap: 10px; }
            .navbar a { font-size: 11px; }
            .navbar > div:nth-child(3) { font-size: 13px; }
        }
    </style>
</head>
<body>

    <div class="navbar">
        <a href="/">⬅ Kembali ke Beranda</a>
        <div style="font-weight: 300;">|</div>
        <div style="font-size: 16px; font-weight: 500;">Apotek Berva</div>
        <a href="{{ route('keranjang.index') }}" style="margin-left: auto;">Keranjang</a>
    </div>

    <div class="container">
        <h2 class="judul-kategori">Kategori: {{ $nama_kategori }}</h2>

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
                    <div style="width: 100%; height: 130px; background-color: #f0f2f5; border-radius: 6px; display: flex; align-items: center; justify-content: center; color: #b0b0b0; font-size: 13px;">
                        💊 Foto Obat
                    </div>
                    @endif
                    <h3>{{ $item->nama_obat }}</h3>
                    @if($promoAktif)
                        <div style="margin-bottom: 8px;">
                            <span style="background: #ffedd5; color: #ea580c; padding: 3px 8px; border-radius: 999px; font-size: 12px; font-weight: 700;">Promo {{ $diskonPersen }}%</span>
                        </div>
                        <p style="color: #94a3b8; text-decoration: line-through; margin: 0; font-size: 13px;">Rp {{ number_format($item->harga_obat, 0, ',', '.') }}</p>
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
                    <p>Belum ada produk obat yang terdaftar di kategori <strong>"{{ $nama_kategori }}"</strong>.</p>
                </div>
            @endforelse
        </div>
    </div>

</body>
</html>
