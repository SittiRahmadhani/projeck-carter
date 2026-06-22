<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil - Apotek Berva</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <style>
        * { box-sizing: border-box; font-family: Arial, sans-serif; }
        body { margin: 0; background: #f8fafc; color: #334155; }
        .navbar { background: #009688; color: white; padding: 15px 5%; display: flex; justify-content: space-between; align-items: center; }
        .navbar a, .navbar button { color: white; text-decoration: none; font-weight: 600; background: transparent; border: 0; cursor: pointer; font-size: 0.95rem; }
        .container { width: min(1050px, 92%); margin: 30px auto; display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .panel { background: white; border: 1px solid #e2e8f0; border-radius: 8px; padding: 22px; }
        h2, h3 { margin-top: 0; color: #1e293b; }
        label { display: block; font-size: 0.84rem; font-weight: 600; margin-bottom: 6px; color: #334155; }
        input, textarea { width: 100%; padding: 11px; border: 1px solid #cbd5e1; border-radius: 6px; margin-bottom: 14px; outline: none; }
        textarea { min-height: 92px; resize: vertical; }
        .btn { border: 0; border-radius: 6px; padding: 11px 15px; cursor: pointer; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 7px; }
        .btn-primary { background: #009688; color: white; }
        .alert { padding: 12px; border-radius: 6px; margin-bottom: 16px; font-size: 0.9rem; }
        .alert-success { background: #dcfce7; color: #166534; }
        .alert-error { background: #fee2e2; color: #b91c1c; }
        .meta { display: flex; align-items: center; gap: 14px; margin-bottom: 18px; }
        .avatar { width: 54px; height: 54px; border-radius: 50%; background: #e0f2f1; color: #00796b; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; }
        .item { display: flex; justify-content: space-between; gap: 12px; padding: 12px 0; border-bottom: 1px solid #e2e8f0; }
        .badge { display: inline-block; background: #e0f2f1; color: #00796b; padding: 4px 8px; border-radius: 4px; font-size: 0.78rem; font-weight: 700; }
        #map { height: 240px; border-radius: 8px; margin-bottom: 14px; }
        @media (max-width: 800px) { .container { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <div class="navbar">
        <a href="/"><i class="fa-solid fa-arrow-left"></i> Beranda</a>
        <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
            @csrf
            <button type="submit"><i class="fa-solid fa-right-from-bracket"></i> Keluar</button>
        </form>
    </div>

    <main class="container">
        <section class="panel">
            <div class="meta">
                <div class="avatar"><i class="fa-regular fa-user"></i></div>
                <div>
                    <h2 style="margin-bottom: 4px;">{{ $user->nama }}</h2>
                    <span class="badge">{{ $user->role ?? 'Pasien' }}</span>
                </div>
            </div>

            @if(session('sukses'))
                <div class="alert alert-success">{{ session('sukses') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-error">{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('profil.update') }}" method="POST">
                @csrf
                <label>Nama Lengkap</label>
                <input type="text" name="nama" value="{{ old('nama', $user->nama) }}" required>

                <label>Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required>

                <label>Alamat</label>
                <textarea name="alamat" required>{{ old('alamat', $user->alamat) }}</textarea>

                <label>No. HP</label>
                <input type="text" name="no_hp" value="{{ old('no_hp', $user->no_hp ?? '') }}">

                <label>Titik Alamat</label>
                <button class="btn" type="button" id="lokasi-saya" style="margin-bottom: 10px; background: #e0f2f1; color: #00796b;"><i class="fa-solid fa-location-crosshairs"></i> Gunakan Lokasi Saya</button>
                <div id="map"></div>
                <input type="hidden" name="latitude" id="latitude" value="{{ old('latitude', $user->latitude ?? '') }}">
                <input type="hidden" name="longitude" id="longitude" value="{{ old('longitude', $user->longitude ?? '') }}">

                <label>Password Baru</label>
                <input type="password" name="password" placeholder="Kosongkan jika tidak diganti">

                <button class="btn btn-primary" type="submit"><i class="fa-solid fa-floppy-disk"></i> Simpan Profil</button>
            </form>
        </section>

        <section class="panel">
            <h3>Pesanan Terakhir</h3>
            @forelse($pesananSaya as $pesanan)
                @if($pesanan->status === 'ditolak')
                    <div class="alert alert-error">
                        <strong>Pesanan #{{ $pesanan->id_pesanan }} ditolak.</strong><br>
                        {{ $pesanan->alasan_penolakan ?: 'Silakan hubungi apotek untuk informasi lebih lanjut.' }}
                    </div>
                @endif
                <div class="item">
                    <div>
                        <strong>Pesanan #{{ $pesanan->id_pesanan }}</strong>
                        <div style="font-size: 0.82rem; color: #64748b;">{{ date('d M Y', strtotime($pesanan->tanggal_pesanan)) }}</div>
                    </div>
                    <div style="text-align: right;">
                        <span class="badge">{{ $pesanan->status }}</span>
                        <div style="margin-top: 6px;">
                            <a href="{{ route('pembayaran.show', $pesanan->id_pesanan) }}" style="color: #009688; text-decoration: none; font-weight: 700;">Detail</a>
                        </div>
                    </div>
                </div>
            @empty
                <p style="color: #64748b;">Belum ada pesanan.</p>
            @endforelse
        </section>
    </main>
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
</body>
</html>
