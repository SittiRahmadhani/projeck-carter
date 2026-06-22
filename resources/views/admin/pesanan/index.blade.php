@extends('layouts.admin')

@section('content')
<div style="background: white; padding: 25px; border-radius: 8px; border: 1px solid #e2e8f0; margin-top: 20px;">
    <h1 style="font-size: 1.2rem; color: #1e293b; margin-bottom: 20px;">Daftar Pesanan</h1>

    @if(session('sukses'))
        <div style="background: #dcfce7; color: #166534; padding: 10px; border-radius: 6px; margin-bottom: 15px; font-size: 0.85rem;">
            {{ session('sukses') }}
        </div>
    @endif

    @if(session('error'))
        <div style="background: #fee2e2; color: #b91c1c; padding: 10px; border-radius: 6px; margin-bottom: 15px; font-size: 0.85rem;">
            {{ session('error') }}
        </div>
    @endif

    <div class="table-wrap">
    <table border="0" cellpadding="10" style="width: 100%; min-width: 1050px; border-collapse: collapse; font-family: sans-serif; font-size: 0.88rem;">
        <thead>
            <tr style="background: #f8fafc; border-bottom: 2px solid #e2e8f0; color: #64748b;">
                <th style="text-align: left;">ID</th>
                <th style="text-align: left;">Pelanggan</th>
                <th style="text-align: left;">Tanggal</th>
                <th style="text-align: left;">Total</th>
                <th style="text-align: left;">Metode</th>
                <th style="text-align: left;">Status Bayar</th>
                <th style="text-align: left;">Status Pesanan</th>
                <th style="text-align: left;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pesananTerbaru as $pesanan)
                @php
                    $labelMetode = [
                        'tf' => 'TF',
                        'transfer_bank' => 'TF',
                        'wa' => 'WA',
                        'cod' => 'COD',
                        'qris' => 'QRIS',
                    ][$pesanan->metode] ?? '-';

                    $opsiStatus = [
                        'menunggu pembayaran', 'menunggu verifikasi pembayaran',
                        'menunggu konfirmasi whatsapp', 'diproses', 'dikirim',
                        'selesai', 'dibatalkan',
                    ];

                    $opsiStatusBayar = [
                        'belum bayar',
                        'menunggu verifikasi transfer',
                        'menunggu konfirmasi whatsapp',
                        'menunggu konfirmasi cod',
                        'terverifikasi manual',
                        'gagal',
                        'dibatalkan',
                    ];
                @endphp
                <tr style="border-bottom: 1px solid #e2e8f0;">
                    <td>{{ $pesanan->id_pesanan }}</td>
                    <td>{{ $pesanan->nama }}</td>
                    <td>{{ date('d M Y', strtotime($pesanan->tanggal_pesanan)) }}</td>
                    <td>Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</td>
                    <td>{{ $labelMetode }}</td>
                    <td>
                        <span style="background: #e0f2f1; color: #00796b; padding: 4px 8px; border-radius: 4px; font-size: 0.78rem;">
                            {{ $pesanan->status_bayar ?? 'belum bayar' }}
                        </span>
                        @if(!empty($pesanan->metode))
                            <form action="{{ route('admin.pesanan.status-pembayaran', $pesanan->id_pesanan) }}" method="POST" style="display: flex; gap: 6px; flex-wrap: wrap; margin-top: 8px;">
                                @csrf
                                <select name="status_bayar" style="border: 1px solid #cbd5e1; border-radius: 5px; padding: 6px; font-size: 0.76rem; max-width: 180px;">
                                    @foreach($opsiStatusBayar as $statusBayar)
                                        <option value="{{ $statusBayar }}" {{ ($pesanan->status_bayar ?? 'belum bayar') === $statusBayar ? 'selected' : '' }}>
                                            {{ $statusBayar }}
                                        </option>
                                    @endforeach
                                </select>
                                <button type="submit" style="background: #0f766e; color: white; border: none; padding: 6px 9px; border-radius: 5px; cursor: pointer; font-size: 0.76rem;">
                                    Simpan
                                </button>
                            </form>
                        @endif
                        @if(!empty($pesanan->bukti_bayar))
                            <div style="margin-top: 6px;">
                                <a href="{{ route('admin.pesanan.bukti', $pesanan->id_pesanan) }}" target="_blank" style="color: #009688; text-decoration: none; font-weight: 600; font-size: 0.78rem;">
                                    Lihat Bukti
                                </a>
                            </div>
                        @endif
                    </td>
                    <td>
                        <span style="background: #f1f5f9; color: #475569; padding: 4px 8px; border-radius: 4px; font-size: 0.78rem;">
                            {{ $pesanan->status }}
                        </span>
                        @if($pesanan->status === 'menunggu validasi' && !empty($pesanan->foto_resep))
                            <div style="background: #fff7ed; color: #c2410c; padding: 6px 8px; border-radius: 5px; font-size: 0.76rem; font-weight: 700; margin-top: 7px; max-width: 190px;">
                                Resep menunggu konfirmasi admin
                            </div>
                        @endif
                        @if($pesanan->status === 'ditolak' && $pesanan->alasan_penolakan)
                            <div style="color: #b91c1c; font-size: 0.75rem; margin-top: 6px; max-width: 180px;">
                                {{ $pesanan->alasan_penolakan }}
                            </div>
                        @endif
                    </td>
                    <td style="min-width: 230px;">
                        @if($pesanan->status === 'menunggu validasi')
                            <div style="display: flex; gap: 6px; margin-bottom: 8px;">
                                @if(!empty($pesanan->foto_resep))
                                    <a href="{{ route('admin.pesanan.resep', $pesanan->id_pesanan) }}" target="_blank" style="background: #ffedd5; color: #c2410c; border: none; padding: 7px 10px; border-radius: 5px; cursor: pointer; text-decoration: none; font-weight: 700;">
                                        Lihat Resep
                                    </a>
                                @endif
                                <form action="{{ route('admin.pesanan.setujui', $pesanan->id_pesanan) }}" method="POST">
                                    @csrf
                                    <button type="submit" style="background: #009688; color: white; border: none; padding: 7px 10px; border-radius: 5px; cursor: pointer;">
                                        {{ !empty($pesanan->foto_resep) ? 'Konfirmasi Resep' : 'Setujui' }}
                                    </button>
                                </form>
                                <button type="button" onclick="document.getElementById('tolak-{{ $pesanan->id_pesanan }}').style.display='block'" style="background: #fee2e2; color: #b91c1c; border: none; padding: 7px 10px; border-radius: 5px; cursor: pointer;">
                                    {{ !empty($pesanan->foto_resep) ? 'Tolak Resep' : 'Tolak' }}
                                </button>
                            </div>
                            <form id="tolak-{{ $pesanan->id_pesanan }}" action="{{ route('admin.pesanan.tolak', $pesanan->id_pesanan) }}" method="POST" style="display: none; margin-bottom: 8px;">
                                @csrf
                                <textarea name="alasan_penolakan" required placeholder="{{ !empty($pesanan->foto_resep) ? 'Alasan resep ditolak' : 'Alasan penolakan' }}" style="width: 100%; min-height: 60px; border: 1px solid #fecaca; border-radius: 5px; padding: 7px;"></textarea>
                                <button type="submit" style="background: #dc2626; color: white; border: none; padding: 7px 10px; border-radius: 5px; cursor: pointer;">Kirim Penolakan</button>
                            </form>
                        @elseif(!in_array($pesanan->status, ['selesai', 'ditolak', 'dibatalkan']))
                            <form action="{{ route('admin.pesanan.status', $pesanan->id_pesanan) }}" method="POST" style="display: flex; gap: 8px; align-items: center; flex-wrap: wrap; margin-bottom: 8px;">
                                @csrf
                                <select name="status" style="border: 1px solid #cbd5e1; border-radius: 5px; padding: 7px; font-size: 0.8rem;">
                                    @foreach($opsiStatus as $status)
                                        <option value="{{ $status }}">{{ $status }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" style="background: #009688; color: white; border: none; padding: 7px 10px; border-radius: 5px; cursor: pointer;">Simpan</button>
                            </form>
                        @endif
                        @if(!empty($pesanan->foto_resep) && $pesanan->status !== 'menunggu validasi')
                            <a href="{{ route('admin.pesanan.resep', $pesanan->id_pesanan) }}" target="_blank" style="color: #ea580c; text-decoration: none; font-weight: 600; display: block; margin-bottom: 5px;">Lihat Resep</a>
                        @endif
                        <a href="{{ route('pembayaran.show', $pesanan->id_pesanan) }}" style="color: #009688; text-decoration: none; font-weight: 600;">
                            Detail Pembayaran
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align: center; color: #94a3b8; padding: 30px;">Belum ada pesanan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    </div>
</div>
@endsection
