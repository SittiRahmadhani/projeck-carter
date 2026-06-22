@extends('layouts.admin')

@section('content')
<div style="display:flex; justify-content:space-between; align-items:center; gap:12px; margin-bottom:18px;">
    <div><h2>Manajemen Stok</h2><p style="color:#64748b;">Penyesuaian stok tercatat sebagai riwayat mutasi.</p></div>
    <a href="{{ route('admin.stok.cetak') }}" target="_blank" style="background:#009688;color:white;padding:10px 14px;border-radius:6px;text-decoration:none;">Cetak / PDF</a>
</div>
@if(session('sukses')) <div style="background:#dcfce7;color:#166534;padding:10px;border-radius:6px;margin-bottom:12px;">{{ session('sukses') }}</div> @endif
@if(session('error')) <div style="background:#fee2e2;color:#b91c1c;padding:10px;border-radius:6px;margin-bottom:12px;">{{ session('error') }}</div> @endif
<div class="table-wrap" style="background:white;border:1px solid #e2e8f0;border-radius:8px;padding:18px;">
<table style="width:100%;min-width:800px;border-collapse:collapse;">
    <thead><tr style="text-align:left;border-bottom:2px solid #e2e8f0;"><th>Obat</th><th>Stok</th><th>Minimum</th><th>Status</th><th>Penyesuaian</th></tr></thead>
    <tbody>
    @foreach($daftarObat as $obat)
        <tr style="border-bottom:1px solid #e2e8f0;">
            <td style="padding:12px 0;">{{ $obat->nama_obat }}</td><td>{{ $obat->stok }}</td><td>{{ $obat->stok_minimum }}</td>
            <td><strong style="color:{{ $obat->stok <= $obat->stok_minimum ? '#dc2626' : '#16a34a' }}">{{ $obat->stok <= $obat->stok_minimum ? 'Hampir habis' : 'Aman' }}</strong></td>
            <td>
                <form action="{{ route('admin.stok.sesuaikan', $obat->id_obat) }}" method="POST" style="display:flex;gap:6px;flex-wrap:wrap;">
                    @csrf
                    <input type="number" name="perubahan" required placeholder="+10 / -5" style="width:90px;padding:7px;">
                    <input type="number" name="stok_minimum" min="0" value="{{ $obat->stok_minimum }}" style="width:80px;padding:7px;">
                    <input type="text" name="catatan" required placeholder="Alasan" style="padding:7px;">
                    <button style="background:#009688;color:white;border:0;border-radius:5px;padding:7px 10px;">Simpan</button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
{{ $daftarObat->links() }}
</div>
<div style="background:white;border:1px solid #e2e8f0;border-radius:8px;padding:18px;margin-top:18px;">
    <h3>Mutasi Terbaru</h3>
    @forelse($mutasiTerbaru as $mutasi)
        <p style="padding:8px 0;border-bottom:1px solid #f1f5f9;"><strong>{{ $mutasi->nama_obat }}</strong>: {{ $mutasi->stok_sebelum }} → {{ $mutasi->stok_sesudah }} ({{ $mutasi->catatan }})</p>
    @empty <p>Belum ada mutasi stok.</p> @endforelse
</div>
@endsection
