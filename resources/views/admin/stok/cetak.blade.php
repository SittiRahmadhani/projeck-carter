<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><title>Laporan Stok</title>
<style>body{font-family:Arial,sans-serif;color:#222}table{width:100%;border-collapse:collapse}th,td{border:1px solid #bbb;padding:8px;text-align:left}.actions{margin-bottom:18px}@media print{.actions{display:none}}</style>
</head><body>
<div class="actions"><button onclick="window.print()">Print / Simpan PDF</button></div>
<h2>Laporan Stok Apotek Berva</h2><p>Dicetak: {{ now()->format('d M Y H:i') }}</p>
<table><thead><tr><th>Nama Obat</th><th>Kategori</th><th>Stok</th><th>Minimum</th><th>Status</th></tr></thead><tbody>
@foreach($daftarObat as $obat)<tr><td>{{ $obat->nama_obat }}</td><td>{{ $obat->kategori }}</td><td>{{ $obat->stok }}</td><td>{{ $obat->stok_minimum }}</td><td>{{ $obat->stok <= $obat->stok_minimum ? 'Hampir habis' : 'Aman' }}</td></tr>@endforeach
</tbody></table></body></html>
