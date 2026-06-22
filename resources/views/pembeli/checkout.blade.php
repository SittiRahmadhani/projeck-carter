<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Apotek Berva</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <style>
        * { box-sizing: border-box; font-family: Arial, sans-serif; }
        body { margin: 0; background: #f8fafc; color: #334155; }
        .navbar { background: #009688; color: white; padding: 15px 5%; display: flex; justify-content: space-between; align-items: center; }
        .navbar a { color: white; text-decoration: none; font-weight: 600; }
        .container { width: min(1050px, 92%); margin: 30px auto; display: grid; grid-template-columns: 1.4fr 0.9fr; gap: 20px; }
        .panel { background: white; border: 1px solid #e2e8f0; border-radius: 8px; padding: 22px; }
        label { display: block; font-size: 0.84rem; font-weight: 600; margin-bottom: 6px; color: #334155; }
        input, textarea { width: 100%; padding: 11px; border: 1px solid #cbd5e1; border-radius: 6px; margin-bottom: 14px; outline: none; }
        textarea { min-height: 96px; resize: vertical; }
        .btn { border: none; border-radius: 6px; padding: 11px 15px; cursor: pointer; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 7px; }
        .btn-primary { background: #009688; color: white; }
        .item { display: flex; justify-content: space-between; gap: 12px; padding: 12px 0; border-bottom: 1px solid #e2e8f0; }
        .total { display: flex; justify-content: space-between; font-size: 1.08rem; font-weight: 700; color: #0f766e; padding-top: 14px; }
        .error { color: #dc2626; font-size: 0.78rem; margin-top: -8px; margin-bottom: 10px; }
        #map { height: 260px; border-radius: 8px; margin-bottom: 14px; }
        @media (max-width: 800px) { .container { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <div class="navbar">
        <a href="{{ route('keranjang.index') }}"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
        <strong>Checkout</strong>
    </div>

    <main class="container">
        <section class="panel">
            <h2 style="margin-top: 0;">Data Pengiriman</h2>
            <form action="{{ route('checkout.proses') }}" method="POST">
                @csrf
                <label>Nama Penerima</label>
                <input type="text" name="nama_pelanggan" value="{{ old('nama_pelanggan', session('nama')) }}" required>
                @error('nama_pelanggan') <div class="error">{{ $message }}</div> @enderror

                <label>No. HP</label>
                <input type="text" name="no_hp" value="{{ old('no_hp', $user->no_hp ?? '') }}" required>
                @error('no_hp') <div class="error">{{ $message }}</div> @enderror

                <label>Alamat Pengiriman</label>
                <textarea name="alamat" required>{{ old('alamat', $user->alamat ?? '') }}</textarea>
                @error('alamat') <div class="error">{{ $message }}</div> @enderror

                <label>Titik Pengantaran</label>
                <button class="btn" type="button" id="lokasi-saya" style="margin-bottom: 10px; background: #e0f2f1; color: #00796b;"><i class="fa-solid fa-location-crosshairs"></i> Gunakan Lokasi Saya</button>
                <div id="map"></div>
                <input type="hidden" name="latitude" id="latitude" value="{{ old('latitude', $user->latitude ?? '') }}">
                <input type="hidden" name="longitude" id="longitude" value="{{ old('longitude', $user->longitude ?? '') }}">

                <button class="btn btn-primary" type="submit"><i class="fa-solid fa-arrow-right"></i> Buat Pesanan</button>
            </form>
        </section>

        <aside class="panel">
            <h3 style="margin-top: 0;">Ringkasan</h3>
            @foreach($cart as $item)
                <div class="item">
                    <div>
                        <strong>{{ $item['nama'] }}</strong>
                        @if(($item['diskon_persen'] ?? 0) > 0)
                            <div style="font-size: 0.78rem; color: #ea580c; font-weight: 700;">Promo diskon {{ $item['diskon_persen'] }}%</div>
                        @endif
                        <div style="font-size: 0.82rem; color: #64748b;">{{ $item['jumlah'] }} x Rp {{ number_format($item['harga'], 0, ',', '.') }}</div>
                    </div>
                    <span>Rp {{ number_format($item['harga'] * $item['jumlah'], 0, ',', '.') }}</span>
                </div>
            @endforeach
            <div class="total">
                <span>Total</span>
                <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
            </div>
        </aside>
    </main>
</body>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    const latInput = document.getElementById('latitude');
    const lngInput = document.getElementById('longitude');
    const initialLat = Number(latInput.value) || -6.200000;
    const initialLng = Number(lngInput.value) || 106.816666;
    const map = L.map('map').setView([initialLat, initialLng], latInput.value ? 16 : 11);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenStreetMap' }).addTo(map);
    const marker = L.marker([initialLat, initialLng], { draggable: true }).addTo(map);
    function setLocation(lat, lng) {
        marker.setLatLng([lat, lng]); map.setView([lat, lng], 16);
        latInput.value = Number(lat).toFixed(8); lngInput.value = Number(lng).toFixed(8);
    }
    marker.on('dragend', event => { const point = event.target.getLatLng(); setLocation(point.lat, point.lng); });
    map.on('click', event => setLocation(event.latlng.lat, event.latlng.lng));
    document.getElementById('lokasi-saya').addEventListener('click', () => navigator.geolocation?.getCurrentPosition(position => setLocation(position.coords.latitude, position.coords.longitude)));
</script>
</html>
