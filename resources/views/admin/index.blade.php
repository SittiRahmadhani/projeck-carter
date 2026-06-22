@extends('layouts.admin')

@section('content')
<div class="dashboard-content">
    
   
    <div style="margin-bottom: 30px;">
        <h2 style="font-size: 1.4rem; color: #1e293b; font-weight: 600;">Selamat Datang Kembali!</h2>
        <p style="font-size: 0.85rem; color: #64748b;">Berikut adalah ringkasan performa apotek Anda hari ini.</p>
    </div>

    
    <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 40px;">
       
        <div style="background: white; padding: 20px; border-radius: 10px; border: 1px solid #e2e8f0; display: flex; align-items: center; gap: 15px;">
            <div style="width: 48px; height: 48px; background: #e0f2f1; color: #009688; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem;">
                <i class="fa-solid fa-bag-shopping"></i>
            </div>
            <div>
                <h3 style="font-size: 1.4rem; color: #1e293b; margin: 0;">{{ $pesananHariIni }}</h3>
                <p style="font-size: 0.8rem; color: #64748b; margin: 0;">Pesanan Hari Ini</p>
            </div>
        </div>

        <div style="background: white; padding: 20px; border-radius: 10px; border: 1px solid #e2e8f0; display: flex; align-items: center; gap: 15px;">
            <div style="width: 48px; height: 48px; background: #dcfce7; color: #16a34a; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem;">
                <i class="fa-solid fa-money-bill-wave"></i>
            </div>
            <div>
                <h3 style="font-size: 1.15rem; color: #1e293b; margin: 0;">Rp {{ number_format($totalTransaksi, 0, ',', '.') }}</h3>
                <p style="font-size: 0.8rem; color: #64748b; margin: 0;">Total Pendapatan</p>
            </div>
        </div>

        <div style="background: white; padding: 20px; border-radius: 10px; border: 1px solid #e2e8f0; display: flex; align-items: center; gap: 15px;">
            <div style="width: 48px; height: 48px; background: #fee2e2; color: #dc2626; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem;">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
            <div>
                <h3 style="font-size: 1.4rem; color: #1e293b; margin: 0;">{{ $stokMenipis }}</h3>
                <p style="font-size: 0.8rem; color: #64748b; margin: 0;">Stok Mencapai Batas Minimum</p>
            </div>
        </div>

        <div style="background: white; padding: 20px; border-radius: 10px; border: 1px solid #e2e8f0; display: flex; align-items: center; gap: 15px;">
            <div style="width: 48px; height: 48px; background: #ffedd5; color: #ea580c; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem;">
                <i class="fa-solid fa-capsules"></i>
            </div>
            <div>
                <h3 style="font-size: 1.4rem; color: #1e293b; margin: 0;">{{ $totalProduk }}</h3>
                <p style="font-size: 0.8rem; color: #64748b; margin: 0;">Total Jenis Obat</p>
            </div>
        </div>

    </div>

    <div style="display: grid; grid-template-columns: 1.2fr 0.8fr; gap: 20px; margin-bottom: 40px;">
        <div style="background: white; padding: 25px; border-radius: 12px; border: 1px solid #e2e8f0;">
            <div style="display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 18px;">
                <div>
                    <h4 style="font-size: 1rem; color: #1e293b; margin: 0 0 4px 0; font-weight: 600;">Promo & Diskon Aktif</h4>
                    <p style="font-size: 0.8rem; color: #64748b; margin: 0;">Pantau produk yang sedang tampil sebagai promo menarik di beranda.</p>
                </div>
                <span style="background: #ffedd5; color: #ea580c; padding: 6px 10px; border-radius: 6px; font-size: 0.8rem; font-weight: 700;">
                    {{ $jumlahPromoAktif }} promo
                </span>
            </div>

            <div style="display: flex; flex-direction: column; gap: 12px;">
                @forelse($promoAktif as $promo)
                    @php
                        $hargaPromo = max(0, $promo->harga_obat - ($promo->harga_obat * $promo->diskon_persen / 100));
                    @endphp
                    <div style="display: grid; grid-template-columns: 1fr auto; gap: 12px; align-items: center; padding: 12px; background: #fff7ed; border: 1px solid #fed7aa; border-radius: 8px;">
                        <div>
                            <strong style="display: block; color: #1e293b; font-size: 0.9rem; margin-bottom: 4px;">{{ $promo->nama_obat }}</strong>
                            <span style="color: #94a3b8; text-decoration: line-through; font-size: 0.76rem;">Rp {{ number_format($promo->harga_obat, 0, ',', '.') }}</span>
                            <span style="color: #009688; font-weight: 700; font-size: 0.86rem; margin-left: 6px;">Rp {{ number_format($hargaPromo, 0, ',', '.') }}</span>
                        </div>
                        <span style="background: #ea580c; color: white; padding: 6px 9px; border-radius: 6px; font-size: 0.78rem; font-weight: 700;">
                            Diskon {{ $promo->diskon_persen }}%
                        </span>
                    </div>
                @empty
                    <div style="text-align: center; padding: 24px 12px; color: #64748b; background: #f8fafc; border-radius: 8px; border: 1px dashed #cbd5e1;">
                        <i class="fa-solid fa-tags" style="display: block; font-size: 1.6rem; color: #94a3b8; margin-bottom: 8px;"></i>
                        <p style="font-size: 0.85rem; margin: 0;">Belum ada promo aktif. Aktifkan diskon dari halaman produk.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <div style="background: #0f766e; color: white; padding: 25px; border-radius: 12px; display: flex; flex-direction: column; justify-content: space-between; gap: 20px;">
            <div>
                <div style="width: 48px; height: 48px; background: rgba(255,255,255,0.16); border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; margin-bottom: 16px;">
                    <i class="fa-solid fa-percent"></i>
                </div>
                <h4 style="font-size: 1.1rem; margin-bottom: 8px;">Atur Promo Lebih Cepat</h4>
                <p style="font-size: 0.86rem; line-height: 1.5; color: rgba(255,255,255,0.86);">Gunakan halaman produk untuk memilih obat, mengaktifkan promo, dan mengatur besar diskon.</p>
            </div>
            <a href="{{ route('admin.obat') }}" style="background: white; color: #0f766e; text-decoration: none; padding: 10px 14px; border-radius: 6px; font-weight: 700; font-size: 0.85rem; text-align: center;">
                Kelola Promo Produk
            </a>
        </div>
    </div>

    <div style="background: white; padding: 25px; border-radius: 12px; border: 1px solid #e2e8f0;">
        <h4 style="font-size: 1rem; color: #1e293b; margin-bottom: 20px; font-weight: 600;">Pesanan Masuk Terbaru</h4>
        
        <div style="display: flex; flex-direction: column; gap: 15px;">
            @forelse($pesananTerbaru as $pesanan)
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 12px 0; border-bottom: 1px solid #f1f5f9;">
                    <div>
                        <strong style="color: #1e293b; font-size: 0.9rem;">{{ $pesanan->nama }}</strong>
                        <p style="font-size: 0.75rem; color: #64748b; margin-top: 3px;">
                            Tanggal: {{ date('d M Y', strtotime($pesanan->tanggal_pesanan)) }}
                        </p>
                    </div>
                    <div style="text-align: right;">
                        <span style="color: #009688; font-weight: 600; font-size: 0.9rem; display: block;">
                            Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}
                        </span>
                        <span style="font-size: 0.75rem; background: #e0f2f1; color: #00796b; padding: 1px 6px; border-radius: 4px; display: inline-block; margin-top: 3px;">
                            {{ $pesanan->status }}
                        </span>
                    </div>
                </div>
            @empty
                <p style="text-align: center; color: #64748b; font-size: 0.85rem; padding: 20px 0;">Belum ada data transaksi masuk.</p>
            @endforelse
        </div>
    </div>

</div>
@endsection
</div>

