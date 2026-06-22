<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran - Apotek Berva</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * { box-sizing: border-box; font-family: Arial, sans-serif; }
        body { margin: 0; background: #f8fafc; color: #334155; }
        .navbar { background: #009688; color: white; padding: 15px 5%; display: flex; justify-content: space-between; align-items: center; }
        .navbar a { color: white; text-decoration: none; font-weight: 600; }
        .container { width: min(1050px, 92%); margin: 30px auto; display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .panel { background: white; border: 1px solid #e2e8f0; border-radius: 8px; padding: 22px; }
        .alert { padding: 12px; border-radius: 6px; margin-bottom: 16px; font-size: 0.9rem; background: #dcfce7; color: #166534; }
        .alert-error { background: #fee2e2; color: #b91c1c; }
        .item { display: flex; justify-content: space-between; gap: 12px; padding: 12px 0; border-bottom: 1px solid #e2e8f0; }
        .total { display: flex; justify-content: space-between; font-size: 1.1rem; font-weight: 700; color: #0f766e; padding-top: 14px; }
        label { display: block; font-size: 0.84rem; font-weight: 600; margin-bottom: 8px; color: #334155; }
        select, input { width: 100%; padding: 11px; border: 1px solid #cbd5e1; border-radius: 6px; margin-bottom: 16px; }
        .btn { border: none; border-radius: 6px; padding: 11px 15px; cursor: pointer; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 7px; background: #009688; color: white; }
        .info { background: #f1f5f9; border-radius: 6px; padding: 12px; font-size: 0.88rem; color: #475569; margin-bottom: 16px; line-height: 1.55; }
        .badge { display: inline-block; background: #e0f2f1; color: #00796b; padding: 5px 9px; border-radius: 5px; font-size: 0.8rem; font-weight: 700; }
        .hint { font-size: 0.78rem; color: #64748b; margin: -10px 0 14px; line-height: 1.45; }
        @media (max-width: 800px) { .container { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <div class="navbar">
        <a href="/"><i class="fa-solid fa-house"></i> Beranda</a>
        <strong>Pembayaran</strong>
    </div>

    <main class="container">
        <section class="panel">
            <h2 style="margin-top: 0;">Pesanan #{{ $pesanan->id_pesanan }}</h2>
            @if(session('sukses'))
                <div class="alert">{{ session('sukses') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif
            @if($pesanan->status === 'ditolak')
                <div class="alert alert-error">
                    <strong>Pesanan ditolak.</strong><br>
                    {{ $pesanan->alasan_penolakan ?: 'Silakan hubungi apotek untuk informasi lebih lanjut.' }}
                </div>
            @endif
            <p>Status pesanan: <span class="badge">{{ $pesanan->status }}</span></p>

            @foreach($detailPesanan as $detail)
                @php
                    $hargaSatuan = $detail->jumlah > 0 ? $detail->subtotal / $detail->jumlah : $detail->subtotal;
                @endphp
                <div class="item">
                    <div>
                        <strong>{{ $detail->nama_obat }}</strong>
                        <div style="font-size: 0.82rem; color: #64748b;">{{ $detail->jumlah }} x Rp {{ number_format($hargaSatuan, 0, ',', '.') }}</div>
                    </div>
                    <span>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</span>
                </div>
            @endforeach
            <div class="total">
                <span>Total Bayar</span>
                <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
            </div>
            @if($riwayatStatus->isNotEmpty())
                <h3 style="margin-top: 24px;">Riwayat Status</h3>
                @foreach($riwayatStatus as $riwayat)
                    <div style="border-left: 3px solid #009688; padding: 2px 0 12px 12px; margin-left: 4px;">
                        <strong style="text-transform: capitalize;">{{ $riwayat->status_baru }}</strong>
                        <div style="font-size: 0.78rem; color: #64748b;">{{ date('d M Y H:i', strtotime($riwayat->created_at)) }}</div>
                        @if($riwayat->catatan)<div style="font-size: 0.82rem; margin-top: 3px;">{{ $riwayat->catatan }}</div>@endif
                    </div>
                @endforeach
            @endif
        </section>

        <section class="panel">
            <h3 style="margin-top: 0;">Metode Pembayaran</h3>

            @if($pembayaran)
                @php
                    $labelMetode = [
                        'tf' => 'Transfer Bank (TF)',
                        'transfer_bank' => 'Transfer Bank (TF)',
                        'wa' => 'WhatsApp (WA)',
                        'cod' => 'COD',
                    ][$pembayaran->metode] ?? ucfirst(str_replace('_', ' ', $pembayaran->metode));
                @endphp
                <div class="info">
                    Pembayaran sudah dikirim dengan metode <strong>{{ $labelMetode }}</strong>.
                    Status bayar: <strong>{{ $pembayaran->status_bayar }}</strong>.
                </div>
            @endif

            <div class="info">
                Transfer Bank: BCA 1234567890 a.n. Apotek Berva<br>
                WhatsApp: admin akan menghubungi nomor {{ $pesanan->no_hp ?? '-' }} untuk konfirmasi<br>
                COD: bayar saat obat diterima
            </div>

            @if(in_array($pesanan->status, ['disetujui', 'menunggu pembayaran']))
            <form action="{{ route('pembayaran.proses', $pesanan->id_pesanan) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <label>Pilih Metode</label>
                <select name="metode" id="metode-pembayaran" required>
                    <option value="tf">Transfer Bank (TF)</option>
                    <option value="wa">WhatsApp (WA)</option>
                    <option value="cod">COD</option>
                </select>

                <div class="info">Status pembayaran akan diinput manual oleh admin setelah data pembayaran diterima.</div>

                <div id="bukti-transfer-box">
                    <label>Bukti Transfer</label>
                    <input type="file" name="bukti_bayar" accept="image/*">
                    <p class="hint">Khusus TF, unggah bukti transfer. WA dan COD tidak wajib upload bukti.</p>
                </div>

                <button class="btn" type="submit"><i class="fa-solid fa-paper-plane"></i> Kirim Pembayaran</button>
            </form>
            @elseif($pesanan->status === 'menunggu validasi')
                <div class="info">Pesanan sedang diperiksa admin. Form pembayaran akan tersedia setelah pesanan disetujui.</div>
            @endif
        </section>
    </main>
    <script>
        const metodePembayaran = document.getElementById('metode-pembayaran');
        const buktiTransferBox = document.getElementById('bukti-transfer-box');

        function aturBuktiTransfer() {
            buktiTransferBox.style.display = metodePembayaran.value === 'tf' ? 'block' : 'none';
        }

        if (metodePembayaran) {
            metodePembayaran.addEventListener('change', aturBuktiTransfer);
            aturBuktiTransfer();
        }
    </script>
</body>
</html>
