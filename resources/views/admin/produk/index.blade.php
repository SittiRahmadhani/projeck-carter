@extends('layouts.admin')

@section('content')
<div style="background: white; padding: 25px; border-radius: 8px; border: 1px solid #e2e8f0; margin-top: 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.02);">
    <style>
        .header-produk { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; gap: 15px; flex-wrap: wrap; }
        .modal-content-custom { background: #fff; padding: 30px; border-radius: 10px; width: 95%; max-width: 450px; position: relative; text-align: left; box-shadow: 0 4px 25px rgba(0,0,0,0.2); font-family: sans-serif; max-height: 90vh; overflow-y: auto; }
        @media (max-width: 576px) {
            .header-produk { flex-direction: column; align-items: stretch; }
            .header-produk h3 { text-align: center; }
            .btn-tambah { text-align: center; }
            
            /* Sembunyikan kolom kategori dan deskripsi di HP agar tampilan lebih ringkas */
            .col-kategori, .col-deskripsi, .col-promo { display: none !important; }
            
            /* Sesuaikan lebar minimal tabel untuk layar kecil */
            .table-wrap table { min-width: 700px !important; }
        }
        .table-wrap { width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch; }
    </style>

    <!-- HEADER TABEL & TOMBOL TAMBAH -->
    <div class="header-produk">
        <h3 style="font-size: 1.1rem; font-weight: 600; color: #1e293b; font-family: sans-serif; margin: 0;">Daftar Produk Obat</h3>
        <a href="#modal-tambah-obat" class="btn-tambah" style="background: #009688; color: white; border: none; padding: 10px 18px; border-radius: 6px; font-weight: 500; cursor: pointer; font-size: 0.85rem; text-decoration: none; font-family: sans-serif;">
            + Tambah Produk Baru
        </a>
    </div>

    <!-- FORM PENCARIAN -->
    <div style="margin-bottom: 20px;">
        <form action="{{ route('admin.obat') }}" method="GET" style="display: flex; gap: 8px; flex-wrap: wrap;">
            <input type="text" name="cari" value="{{ request('cari') }}" 
                   placeholder="Cari nama obat atau kategori..." 
                   style="flex: 1; min-width: 200px; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 0.85rem; outline: none; font-family: sans-serif;">
            <button type="submit" style="background: #1e293b; color: white; border: none; padding: 10px 20px; border-radius: 6px; font-weight: 500; cursor: pointer; font-size: 0.85rem; font-family: sans-serif;">
                Cari
            </button>
            @if(request('cari'))
                <a href="{{ route('admin.obat') }}" style="background: #f1f5f9; color: #64748b; border: 1px solid #e2e8f0; padding: 10px 15px; border-radius: 6px; font-size: 0.85rem; text-decoration: none; display: flex; align-items: center; font-family: sans-serif;">Reset</a>
            @endif
        </form>
    </div>

    <!-- Notifikasi Sukses -->
    @if(session('sukses'))
        <div style="background: #dcfce7; color: #16a34a; padding: 10px; border-radius: 6px; margin-bottom: 15px; font-size: 0.85rem; font-family: sans-serif;">
            {{ session('sukses') }}
        </div>
    @endif

    <!-- TABEL DATA PRODUK -->
    <div class="table-wrap">
    <table style="width: 100%; min-width: 1050px; border-collapse: collapse; text-align: left; font-size: 0.85rem; font-family: sans-serif;">
        <thead>
            <tr style="background: #f8fafc; border-bottom: 2px solid #e2e8f0; color: #64748b;">
                <th style="padding: 12px; border: 1px solid #ddd;">Foto Obat</th>
                <th style="padding: 12px 15px;">Nama Produk</th>
                <th style="padding: 12px 15px;">Harga</th>
                <th class="col-promo" style="padding: 12px 15px;">Promo</th>
                <th style="padding: 12px 15px;">Stok</th>
                <th class="col-kategori" style="padding: 12px 15px;">Kategori</th>
                <th class="col-deskripsi" style="padding: 12px 15px;">Deskripsi</th>
                <th style="padding: 12px 15px; text-align: center;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($daftarObat as $obat)
                @php
                    $diskonPersen = (int) ($obat->diskon_persen ?? 0);
                    $promoAktif = !empty($obat->promo_aktif) && $diskonPersen > 0;
                    $hargaPromo = $promoAktif
                        ? max(0, $obat->harga_obat - ($obat->harga_obat * $diskonPersen / 100))
                        : $obat->harga_obat;
                @endphp
                <tr>
                    <td style="padding: 10px; text-align: center; width: 80px;">
                        @if(isset($obat->foto_obat) && $obat->foto_obat)
                            <img src="{{ route('produk.foto', $obat->id_obat) }}" alt="Foto" style="width: 60px; height: 60px; object-fit: cover; border-radius: 4px;">
                        @else
                            <span style="color: #94a3b8; font-size: 11px; font-style: italic;">No Image</span>
                        @endif
                    </td> 
                    <td style="padding: 14px 15px; font-weight: 600; color: #1e293b;">{{ $obat->nama_obat }}</td>
                    <td style="padding: 14px 15px; font-weight: 500; color: #009688;">
                        @if($promoAktif)
                            <div style="color: #94a3b8; text-decoration: line-through; font-size: 0.76rem;">Rp {{ number_format($obat->harga_obat, 0, ',', '.') }}</div>
                            <div style="color: #009688; font-weight: 700;">Rp {{ number_format($hargaPromo, 0, ',', '.') }}</div>
                        @else
                            Rp {{ number_format($obat->harga_obat, 0, ',', '.') }}
                        @endif
                    </td>
                    <td class="col-promo" style="padding: 14px 15px;">
                        @if($promoAktif)
                            <span style="background: #ffedd5; color: #ea580c; padding: 3px 10px; border-radius: 999px; font-weight: 700;">
                                Diskon {{ $diskonPersen }}%
                            </span>
                        @else
                            <span style="color: #94a3b8;">-</span>
                        @endif
                    </td>
                    <td style="padding: 14px 15px;">
                        <span style="background: #e0f2f1; color: #00796b; padding: 3px 10px; border-radius: 4px; font-weight: 500;">
                            {{ $obat->stok }} pcs
                        </span>
                    </td>
                    <td class="col-kategori" style="padding: 14px 15px; font-weight: 600; color: #1e293b;">{{ $obat->kategori ?? ''}}</td>
                    <td class="col-deskripsi" style="padding: 14px 15px; color: #64748b;">{{ $obat->deskripsi ?? '-' }}</td>
                    <td style="padding: 14px 15px; text-align: center; display: flex; gap: 8px; justify-content: center;">
                        
                        <!-- Tombol Edit -->
                        <button type="button" onclick="bukaModalEdit({{ json_encode($obat) }})" style="background: #e2e8f0; color: #475569; border: none; padding: 6px 12px; border-radius: 4px; cursor: pointer; font-size: 0.75rem; font-weight: 500;">
                            Edit
                        </button>

                        <!-- FORM UTAMA UNTUK AKSI HAPUS OBAT -->
                        <form action="{{ route('admin.produk.hapus', $obat->id_obat) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                            @csrf
                            @method('DELETE')
                            
                            <button type="submit" style="background: #fee2e2; color: #dc2626; border: none; padding: 6px 12px; border-radius: 4px; cursor: pointer; font-size: 0.75rem; font-weight: 500;">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
            <tr>
                <td colspan="8" style="text-align: center; color: #94a3b8; padding: 30px 0;">Belum ada data obat di database.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    </div>

    <!-- Navigasi Pagination -->
    <div style="margin-top: 20px;">
        {{ $daftarObat->links() }}
    </div>
</div>
<!-- POP-UP MODAL TAMBAH OBAT -->
<div id="modal-tambah-obat" style="position: fixed; top: 0; bottom: 0; left: 0; right: 0; background: rgba(0,0,0,0.6); display: none; align-items: center; justify-content: center; z-index: 9999; padding: 15px;">
    <div class="modal-content-custom">
        
        <a href="#" onclick="tutupModalObat()" style="position: absolute; top: 15px; right: 20px; font-size: 26px; font-weight: bold; text-decoration: none; color: #94a3b8; line-height: 1;">&times;</a>
        
        <h3 style="margin-bottom: 20px; color: #009688; font-weight: 600;">Tambah Obat Baru</h3>

        <form action="{{ route('admin.produk.simpan') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div style="margin-bottom: 25px;">
                <label style="display: block; font-size: 0.8rem; font-weight: 500; margin-bottom: 6px; color: #334155;">Foto Produk Obat</label>
                <input type="file" name="foto_obat" accept="image/*" style="width: 100%; font-size: 0.85rem;">
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display: block; font-size: 0.8rem; font-weight: 500; margin-bottom: 6px; color: #334155;">Nama Obat</label>
                <input type="text" name="nama_obat" required placeholder="Contoh: Paracetamol 500mg" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 0.85rem; outline: none;">
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display: block; font-size: 0.8rem; font-weight: 500; margin-bottom: 6px; color: #334155;">Harga Jual (Rp)</label>
                <input type="number" name="harga" required placeholder="Contoh: 5000" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 0.85rem; outline: none;">
            </div>

            <div style="margin-bottom: 15px; background: #fff7ed; border: 1px solid #fed7aa; border-radius: 8px; padding: 12px;">
                <label style="display: flex; align-items: center; gap: 8px; font-size: 0.85rem; font-weight: 600; color: #9a3412; margin-bottom: 10px;">
                    <input type="checkbox" name="promo_aktif" value="1" style="width: auto; margin: 0;">
                    Jadikan Promo Menarik
                </label>
                <label style="display: block; font-size: 0.8rem; font-weight: 500; margin-bottom: 6px; color: #334155;">Potongan Harga (%)</label>
                <input type="number" name="diskon_persen" min="0" max="100" value="0" placeholder="Contoh: 20" style="width: 100%; padding: 10px; border: 1px solid #fdba74; border-radius: 6px; font-size: 0.85rem; outline: none;">
                <small style="display: block; margin-top: 6px; color: #9a3412;">Contoh: isi 20 untuk memotong harga 20%.</small>
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display: block; font-size: 0.8rem; font-weight: 500; margin-bottom: 6px; color: #334155;">kategori obat</label>
                <select name="kategori" required style="width: 100%; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 0.85rem; outline: none; background: #fff;">
                    <option value="obat umum">obat umum</option>
                    <option value="vitamin">vitamin</option>
                    <option value="obat demam">obat demam</option>
                    <option value="perawatan luka">perawatan luka</option>
                    <option value="obat anak">obat anak</option>
                    <option value="obat batuk">obat batuk</option>
                </select>
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display: block; font-size: 0.8rem; font-weight: 500; margin-bottom: 6px; color: #334155;">Jumlah Stok</label>
                <input type="number" name="stok" required placeholder="Contoh: 100" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 0.85rem; outline: none;">
            </div>

            <div style="margin-bottom: 25px;">
                <label style="display: block; font-size: 0.8rem; font-weight: 500; margin-bottom: 6px; color: #334155;">Deskripsi Obat (Opsional)</label>
                <textarea name="deskripsi" placeholder="Contoh: Obat penurun demam dan sakit kepala" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 0.85rem; outline: none; height: 80px; resize: none;"></textarea>
            </div>

            

            <button type="submit" style="background-color: #009688; color: white; width: 100%; padding: 12px; border: none; border-radius: 6px; font-weight: 600; cursor: pointer; font-size: 0.9rem;">
                Simpan ke Gudang
            </button>
        </form>
    </div>
</div>

<!-- POP-UP MODAL EDIT OBAT (DITAMBAHKAN) -->
<div id="modal-edit-obat" style="position: fixed; top: 0; bottom: 0; left: 0; right: 0; background: rgba(0,0,0,0.6); display: none; align-items: center; justify-content: center; z-index: 9999; padding: 15px;">
    <div class="modal-content-custom">
        <a href="#" onclick="tutupModalEdit()" style="position: absolute; top: 15px; right: 20px; font-size: 26px; font-weight: bold; text-decoration: none; color: #94a3b8; line-height: 1;">&times;</a>
        <h3 style="margin-bottom: 20px; color: #009688; font-weight: 600;">Edit Data Obat</h3>

        <form id="formEditObat" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div style="margin-bottom: 15px;">
                <label style="display: block; font-size: 0.8rem; font-weight: 500; margin-bottom: 6px; color: #334155;">Foto Produk (Kosongkan jika tidak ganti)</label>
                <input type="file" name="foto_obat" accept="image/*" style="width: 100%; font-size: 0.85rem;">
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display: block; font-size: 0.8rem; font-weight: 500; margin-bottom: 6px; color: #334155;">Nama Obat</label>
                <input type="text" name="nama_obat" id="edit_nama_obat" required style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px;">
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display: block; font-size: 0.8rem; font-weight: 500; margin-bottom: 6px; color: #334155;">Harga Jual (Rp)</label>
                <input type="number" name="harga" id="edit_harga" required style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px;">
            </div>

            <div style="margin-bottom: 15px; background: #fff7ed; border: 1px solid #fed7aa; border-radius: 8px; padding: 12px;">
                <label style="display: flex; align-items: center; gap: 8px; font-size: 0.85rem; font-weight: 600; color: #9a3412; margin-bottom: 10px;">
                    <input type="checkbox" name="promo_aktif" id="edit_promo_aktif" value="1" style="width: auto; margin: 0;">
                    Jadikan Promo Menarik
                </label>
                <label style="display: block; font-size: 0.8rem; font-weight: 500; margin-bottom: 6px; color: #334155;">Potongan Harga (%)</label>
                <input type="number" name="diskon_persen" id="edit_diskon_persen" min="0" max="100" value="0" style="width: 100%; padding: 10px; border: 1px solid #fdba74; border-radius: 6px;">
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display: block; font-size: 0.8rem; font-weight: 500; margin-bottom: 6px; color: #334155;">Kategori</label>
                <select name="kategori" id="edit_kategori" required style="width: 100%; border: 1px solid #cbd5e1; border-radius: 6px; padding: 10px;">
                    <option value="obat umum">obat umum</option>
                    <option value="vitamin">vitamin</option>
                    <option value="obat demam">obat demam</option>
                    <option value="perawatan luka">perawatan luka</option>
                    <option value="obat anak">obat anak</option>
                    <option value="obat batuk">obat batuk</option>
                </select>
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display: block; font-size: 0.8rem; font-weight: 500; margin-bottom: 6px; color: #334155;">Jumlah Stok</label>
                <input type="number" name="stok" id="edit_stok" required style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px;">
            </div>

            <div style="margin-bottom: 25px;">
                <label style="display: block; font-size: 0.8rem; font-weight: 500; margin-bottom: 6px; color: #334155;">Deskripsi</label>
                <textarea name="deskripsi" id="edit_deskripsi" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; height: 80px;"></textarea>
            </div>

            <button type="submit" style="background-color: #009688; color: white; width: 100%; padding: 12px; border: none; border-radius: 6px; font-weight: 600;">
                Simpan Perubahan
            </button>
        </form>
    </div>
</div>

<script>
    window.addEventListener('hashchange', function() {
        if(window.location.hash === '#modal-tambah-obat') {
            document.getElementById('modal-tambah-obat').style.display = 'flex';
        }
    });
    if(window.location.hash === '#modal-tambah-obat') {
        document.getElementById('modal-tambah-obat').style.display = 'flex';
    }
    
     function bukaModalEdit(obat) {
        // Set action form dinamis ke route update
        document.getElementById('formEditObat').action = '/produk/update/' + obat.id_obat;
        
        // Memasukkan value lama data baris tabel ke input form edit
        document.getElementById('edit_nama_obat').value = obat.nama_obat;
        document.getElementById('edit_harga').value = obat.harga_obat;
        document.getElementById('edit_promo_aktif').checked = Number(obat.promo_aktif ?? 0) === 1;
        document.getElementById('edit_diskon_persen').value = obat.diskon_persen ?? 0;
        document.getElementById('edit_kategori').value = obat.kategori ? obat.kategori.toLowerCase() : 'obat umum';
        document.getElementById('edit_stok').value = obat.stok;
        document.getElementById('edit_deskripsi').value = obat.deskripsi ?? '';
        
        // Tampilkan modal edit
        document.getElementById('modal-edit-obat').style.display = 'flex';
    }
    function tutupModalObat() {
        document.getElementById('modal-tambah-obat').style.display = 'none';
        window.location.hash = '#';
    }
    function tutupModalEdit() {
        document.getElementById('modal-edit-obat').style.display = 'none';
    }
</script>
@endsection
