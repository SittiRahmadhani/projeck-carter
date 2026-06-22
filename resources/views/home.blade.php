<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>APOTEK BERVA</title>
        <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }
        :root {
            --white: #ffffff;
            --primary: #009688;
            --secondary: #00796b;
            --light-bg: #f8fafc;
            --text-dark:#334155;
            --text-light: #64748b;}
        body {
            background-color: var(--light-bg);
            color: var(--text-dark);
            
        }
        .navbar {
            background-color: var(--primary);
            color: var(--white);
            padding: 15px 5%;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .navigasi-icon {
            color: var(--white);
            font-size: 1.2rem;
            margin-left: 20px;
            text-decoration: none;
        }
        .search-bar {
            padding: 8px 15px;
            border: none;
            border-radius: 4px;
            width: 40%;
        }
        .search-form {
            width: 40%;
        }
        .search-form .search-bar {
            width: 100%;
        }
        .brand {
            font-size: 1.2rem;
            font-weight: 600;
        } 
        .search-bar {
            outline: none;
            width: 40%;
            padding: 10px 15px;
            border: none;
            border-radius: 6px;
        }
        .hero-container{
            background-color: var(--primary);
            color: var(--white);
            padding: 30px 5%;
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;
        }
        .hero-welcome{
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .btn-upload{
            background-color: #ff5722;
            color: var(--white);
            font-family: 'Poppins', sans-serif;
            padding: 10px 20px;
            margin-top: 15px;
            border-radius: 5px;
            width: fit-content;
        }
        .upload{
            color: var(--white);
            text-decoration: none;
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
        }
        .btn-upload:hover{
            background-color: #e64a19;
        }
        .promo-box{
            background-color: rgba(255, 255, 255, 0.16);
            padding: 25px;
            border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .promo-box h2{
            margin-bottom: 10px;
            font-size: 1.1rem;
        }
        .promo-list {
            display: grid;
            gap: 10px;
            margin-top: 14px;
        }
        .promo-item {
            background: rgba(255, 255, 255, 0.95);
            color: var(--text-dark);
            border-radius: 8px;
            padding: 12px;
            display: flex;
            justify-content: space-between;
            gap: 12px;
            align-items: center;
        }
        .promo-item strong {
            display: block;
            font-size: 0.88rem;
            margin-bottom: 3px;
        }
        .promo-item span {
            color: var(--text-light);
            font-size: 0.76rem;
        }
        .promo-badge {
            background: #ff5722;
            color: var(--white);
            border-radius: 6px;
            padding: 7px 9px;
            font-size: 0.78rem;
            font-weight: 700;
            white-space: nowrap;
        }
        .promo-note {
            color: rgba(255, 255, 255, 0.9);
            font-size: 0.86rem;
        }
        .main-content{ 
            padding:30px;
}
        .section-title{
            margin-bottom: 25px;
            font-size: 1.1rem;
            font-weight: 600;
        }
        .section-title h2{
            color: var(--text-dark);
            margin-left: 35px;
            margin-bottom: 20px;
        }
        .kategori-grid {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 15px;
            text-align: center;
            margin-left: 10px;
        }
        .kategori-item{
            width: 100%;
            min-width: 0;
            display: flex;
            justify-content: center;
        }
        .tombol-bulat {
            color: #333333;
            width: 65px;
            height: 65px;
            margin: 0 auto 12px;
            background-color: #f1f5f9;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            text-decoration: none;          
        }
        
        .kategori-ikon {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
            border: none;
            background: none;
            cursor: pointer;
            width: 100%;
            min-width: 0;
        }
        .kategori-ikon p{
            font-size: 0.92rem;
            color: var(--text-dark);
            font-family: 'Poppins', sans-serif;
            line-height: 1.25;
        }
        .kategori-grid .kategori-ikon:hover .tombol-bulat {
            transform: scale(1.1);
            color: var(--primary);
            background-color: #f5f5f5;
        }
        
.section-title {
    font-family: 'Poppins', sans-serif;
    font-size: 1.1rem;
    font-weight: 600;
    color: #333333;
    margin: 30px 0 15px 0;
}


.produk-grid {
    margin-left: 90px;
    margin-top: 30px;
    margin-right: 90px;
    display: grid;
    grid-template-columns: repeat(5, 1fr); /* Otomatis membagi rata menjadi 5 kolom ke samping */
    gap: 20px;
    padding-bottom: 30px;
}


.produk-card {
    background-color: #ffffff;
    border-radius: 8px;
    border: 1px solid #e2e8f0;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
    transition: transform 0.2s, box-shadow 0.2s;
}

.produk-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
}


.produk-image {
    background-color: #f0fdf4; /* Warna background kotak gambar sesuai mockup */
    height: 150px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.5rem;
    color: #ff5722; 
    position: relative;
    
}

.produk-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}


.produk-info {
    padding: 12px;
    display: flex;
    flex-direction: column;
    flex-grow: 1;
    
}
.produk-nama {
    font-family: 'Poppins', sans-serif;
    font-size: 0.85rem;
    font-weight: 600;
    color: #1e293b;
    margin-bottom: 4px;
}


.produk-kategori {
    font-family: 'Poppins', sans-serif;
    font-size: 0.75rem;
    color: #64748b;
    margin-bottom: 12px;
}

.produk-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: auto; 
}


.produk-harga {
    font-family: 'Poppins', sans-serif;
    font-size: 0.85rem;
    font-weight: 600;
    color: #009688; 
}
.produk-diskon-badge {
    position: absolute;
    top: 10px;
    left: 10px;
    background: #ff5722;
    color: #ffffff;
    border-radius: 6px;
    padding: 5px 8px;
    font-size: 0.72rem;
    font-weight: 700;
}
.harga-asli {
    display: block;
    color: #94a3b8;
    font-size: 0.72rem;
    text-decoration: line-through;
}
.label-hemat {
    color: #ea580c;
    font-size: 0.72rem;
    font-weight: 700;
    margin-top: 3px;
}
.btn-tambah {
    width: 28px;
    height: 28px;
    background-color: #009688;
    color: #ffffff;
    border: none;
    border-radius: 4px;
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background-color 0.2s;
}

.btn-tambah:hover {
    background-color: #00796b;
}
.produk-terlaris {
    font-family: 'Poppins', sans-serif;
    font-size: 1.1rem;
    font-weight: 600;
    color: #333333;
    margin-left: 90px;
}
  .modal-overlay {
        position: fixed;
        top: 0; bottom: 0; left: 0; right: 0;
        background: rgba(0, 0, 0, 0.6);
        transition: opacity 300ms;
        visibility: hidden;
        opacity: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 9999;
    }
    /* Memicu modal aktif saat tombol '#' diklik */
    .modal-overlay:target {
        visibility: visible;
        opacity: 1;
    }
    .modal-box {
        background: #fff;
        padding: 30px;
        border-radius: 8px;
        width: 450px;
        position: relative;
        text-align: center;
        box-shadow: 0 4px 20px rgba(0,0,0,0.2);
    }
    .modal-close {
        position: absolute;
        top: 15px; right: 20px;
        transition: all 200ms;
        font-size: 30px;
        font-weight: bold;
        text-decoration: none;
        color: #94a3b8;
    }
    .modal-close:hover { color: #334155; }
    .resep-modal {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.58);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 9999;
        padding: 18px;
    }
    .resep-dialog {
        width: min(620px, 100%);
        max-height: 92vh;
        overflow-y: auto;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        box-shadow: 0 24px 70px rgba(15, 23, 42, 0.28);
    }
    .resep-header {
        display: flex;
        justify-content: space-between;
        gap: 16px;
        align-items: flex-start;
        padding: 22px 24px 18px;
        border-bottom: 1px solid #e2e8f0;
    }
    .resep-kicker {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: #00796b;
        font-size: 0.76rem;
        font-weight: 700;
        margin-bottom: 6px;
    }
    .resep-title {
        color: #1e293b;
        font-size: 1.16rem;
        line-height: 1.25;
        margin: 0;
    }
    .resep-subtitle {
        color: #64748b;
        font-size: 0.82rem;
        line-height: 1.5;
        margin-top: 6px;
    }
    .resep-close {
        width: 36px;
        height: 36px;
        border: 0;
        border-radius: 6px;
        background: #f1f5f9;
        color: #64748b;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        flex: 0 0 auto;
    }
    .resep-close:hover {
        background: #e2e8f0;
        color: #334155;
    }
    .resep-body {
        padding: 22px 24px 24px;
    }
    .resep-alert {
        display: flex;
        gap: 10px;
        align-items: flex-start;
        padding: 11px 12px;
        border-radius: 6px;
        margin-bottom: 16px;
        text-align: left;
        font-size: 0.82rem;
        line-height: 1.45;
    }
    .resep-alert-success {
        background: #dcfce7;
        color: #166534;
    }
    .resep-alert-error {
        background: #fee2e2;
        color: #b91c1c;
    }
    .resep-field {
        text-align: left;
        margin-bottom: 18px;
    }
    .resep-field label {
        display: block;
        font-size: 0.8rem;
        font-weight: 700;
        margin-bottom: 7px;
        color: #334155;
    }
    .resep-select,
    .resep-textarea {
        width: 100%;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        background: #ffffff;
        color: #334155;
        font-size: 0.86rem;
        outline: none;
    }
    .resep-select {
        padding: 11px 12px;
    }
    .resep-select:focus,
    .resep-textarea:focus {
        border-color: #009688;
        box-shadow: 0 0 0 3px rgba(0, 150, 136, 0.12);
    }
    .resep-help {
        font-size: 0.78rem;
        color: #64748b;
        margin-top: 7px;
        line-height: 1.45;
    }
    .resep-stepper {
        display: grid;
        grid-template-columns: 34px 1fr 34px 1fr 34px;
        align-items: center;
        gap: 8px;
        margin-bottom: 22px;
    }
    .resep-dot {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: #e2e8f0;
        color: #94a3b8;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.82rem;
        font-weight: 800;
    }
    .resep-dot.active {
        background: #009688;
        color: #ffffff;
    }
    .resep-line {
        height: 3px;
        border-radius: 999px;
        background: #e2e8f0;
    }
    .resep-line.active {
        background: #009688;
    }
    .resep-step-title {
        color: #1e293b;
        font-size: 0.98rem;
        font-weight: 700;
        margin-bottom: 6px;
        text-align: left;
    }
    .resep-step-copy {
        color: #64748b;
        font-size: 0.82rem;
        line-height: 1.5;
        margin-bottom: 16px;
        text-align: left;
    }
    .resep-upload-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }
    .resep-upload-option {
        min-height: 132px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        background: #ffffff;
        cursor: pointer;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        gap: 10px;
        padding: 18px 14px;
        color: #334155;
        text-align: center;
        transition: border-color 0.2s, background-color 0.2s, transform 0.2s;
    }
    .resep-upload-option:hover {
        border-color: #009688;
        background: #f0fdfa;
        transform: translateY(-1px);
    }
    .resep-upload-icon {
        width: 46px;
        height: 46px;
        border-radius: 8px;
        background: #e0f2f1;
        color: #00796b;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
    }
    .resep-upload-option strong {
        font-size: 0.9rem;
    }
    .resep-upload-option span {
        color: #64748b;
        font-size: 0.76rem;
        line-height: 1.35;
    }
    .resep-camera {
        display: none;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        background: #0f172a;
        overflow: hidden;
        margin-top: 14px;
    }
    .resep-camera video {
        width: 100%;
        max-height: 320px;
        display: block;
        background: #0f172a;
        object-fit: contain;
    }
    .resep-camera-actions {
        display: flex;
        gap: 10px;
        padding: 12px;
        background: #ffffff;
    }
    .resep-preview-box {
        min-height: 148px;
        border: 1px dashed #cbd5e1;
        border-radius: 8px;
        background: #f8fafc;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 16px;
        padding: 14px;
    }
    #preview-gambar {
        max-width: 100%;
        max-height: 180px;
        border-radius: 6px;
        border: 1px solid #e2e8f0;
        display: none;
        object-fit: contain;
    }
    #preview-file {
        display: none;
        padding: 12px 14px;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        color: #475569;
        background: #ffffff;
        font-size: 0.84rem;
        max-width: 100%;
        overflow-wrap: anywhere;
    }
    .resep-textarea {
        min-height: 92px;
        padding: 11px 12px;
        resize: vertical;
    }
    .resep-confirm {
        text-align: center;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 24px 18px;
        margin-bottom: 16px;
    }
    .resep-confirm i {
        width: 56px;
        height: 56px;
        border-radius: 50%;
        background: #dcfce7;
        color: #16a34a;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.7rem;
        margin-bottom: 14px;
    }
    .resep-confirm h4 {
        color: #1e293b;
        font-size: 1rem;
        margin-bottom: 6px;
    }
    .resep-confirm p {
        color: #64748b;
        font-size: 0.82rem;
        line-height: 1.5;
    }
    .resep-actions {
        display: flex;
        gap: 10px;
    }
    .resep-btn {
        border: 0;
        border-radius: 6px;
        padding: 11px 14px;
        cursor: pointer;
        font-size: 0.86rem;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 42px;
        text-decoration: none;
    }
    .resep-btn-secondary {
        flex: 1;
        background: #f1f5f9;
        color: #475569;
    }
    .resep-btn-primary {
        flex: 2;
        background: #009688;
        color: #ffffff;
    }
    .resep-btn-danger {
        flex: 1;
        background: #fee2e2;
        color: #b91c1c;
    }
    .resep-btn-accent {
        flex: 2;
        background: #ff5722;
        color: #ffffff;
    }
    .resep-btn:disabled {
        opacity: 0.55;
        cursor: not-allowed;
    }
    @media (min-width: 601px) and (max-width: 1024px) {
        .navbar { gap: 14px; flex-wrap: wrap; padding: 14px 5%; }
        .brand { flex: 1; }
        .search-form { width: 100%; order: 3; }
        .search-form .search-bar, .search-bar { width: 100%; }
        .hero-container { grid-template-columns: 1fr; gap: 16px; padding: 28px 5%; }
        .hero-welcome h1 { font-size: 1.7rem; line-height: 1.25; }
        .promo-box { padding: 18px; }
        .main-content { padding: 24px 5%; }
        .section-title, .produk-terlaris { margin-left: 0 !important; }
        .section-title h2 { margin-left: 0; }
        .kategori-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
            grid-template-rows: repeat(2, auto);
            gap: 18px 14px;
            margin-left: 0;
        }
        .tombol-bulat { width: 68px; height: 68px; }
        .produk-grid { grid-template-columns: repeat(3, minmax(0, 1fr)) !important; margin: 20px 5% 0 !important; }
    }
    @media (max-width: 600px) {
        .navbar { gap: 12px; flex-wrap: wrap; padding: 12px 4%; }
        .brand { font-size: 1rem; }
        .nav-icon { display: flex; align-items: center; gap: 14px; }
        .navigasi-icon { margin-left: 0; font-size: 1.05rem; }
        .search-form { width: 100%; order: 3; }
        .search-form .search-bar, .search-bar { width: 100%; padding: 10px 12px; font-size: 0.82rem; }
        .hero-container { grid-template-columns: 1fr; padding: 22px 4%; gap: 14px; }
        .hero-welcome h1 { font-size: 1.45rem; line-height: 1.25; }
        .hero-welcome p { font-size: 0.86rem; line-height: 1.5; }
        .btn-upload { width: 100%; text-align: center; padding: 11px 14px; }
        .promo-box { padding: 16px; }
        .promo-item { padding: 10px; }
        .main-content { padding: 22px 4% 10px; }
        .section-title, .produk-terlaris { margin-left: 0 !important; }
        .section-title h2 { margin-left: 0; margin-bottom: 16px; font-size: 1rem; }
        .kategori-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
            grid-template-rows: repeat(2, auto);
            gap: 14px 8px;
            margin-left: 0;
        }
        .tombol-bulat { width: 54px; height: 54px; margin-bottom: 8px; font-size: 1.2rem; }
        .kategori-ikon { gap: 7px; }
        .kategori-ikon p { font-size: 0.72rem; }
        .produk-grid { grid-template-columns: repeat(2, minmax(0, 1fr)) !important; gap: 12px !important; margin: 18px 4% 0 !important; }
        .produk-image { height: 118px; }
        .produk-info { padding: 10px !important; }
        .produk-nama { font-size: 0.78rem !important; }
        .produk-harga { font-size: 0.78rem !important; }
        .btn-tambah { width: 30px !important; height: 30px !important; flex: 0 0 30px; }
        #modal-auth > div { width: calc(100% - 24px) !important; max-height: 92vh; overflow-y: auto; padding: 22px !important; }
        .resep-modal { padding: 12px; align-items: flex-end; }
        .resep-dialog { width: 100%; max-height: 94vh; }
        .resep-header, .resep-body { padding-left: 18px; padding-right: 18px; }
        .resep-upload-grid { grid-template-columns: 1fr; }
        .resep-actions { flex-direction: column; }
        .resep-btn-primary, .resep-btn-accent, .resep-btn-secondary { flex: none; width: 100%; }
    }
    </style>
</head>
<body>



    <div class="navbar">
        <div class="brand">
        <i class="fa-solid fa-staff-snake"></i>
            Apotek Berva</div>
        <form action="/" method="GET" class="search-form">
            <input type="search" name="cari" value="{{ request('cari') }}" class="search-bar" placeholder="Cari obat, vitamin, atau suplemen...">
        </form>
        <div class="nav-actions">
            <div class="nav-icon">
                <a href="{{ route('keranjang.index') }}" class="navigasi-icon">
                    <i class="fa-solid fa-cart-shopping"></i>
                </a>
                <a href="{{ session()->has('id_user') ? route('profil.show') : '#modal-auth' }}" class="navigasi-icon">
                    <i class="fa-regular fa-user"></i>
                </a>
            </div>
        </div>
    </div>

    <header class="hero">
        <div class="hero-container">
            <div class="hero-welcome">
                <h1>selamat datang di apotek berva</h1>
                <p>dapatkan obat resep dengan mudah dan aman. unggah resep dokter anda secara online</p>
                 <div class="btn-upload">
                    <a href="{{ session()->has('id_user') ? '#modal-resep' : '#modal-auth' }}" class="upload" >
                    <i class="fa-solid fa-arrow-up-from-bracket"></i> Unggah resep</a></div>
                 </div>
                 <div class="promo-box">
                    <h2>Promo menarik minggu ini</h2>
                    @if(isset($promoMenarik) && $promoMenarik->isNotEmpty())
                        <p class="promo-note">Belanja lebih hemat untuk produk pilihan Apotek Berva.</p>
                        <div class="promo-list">
                            @foreach($promoMenarik as $promo)
                                @php
                                    $hargaPromoHero = max(0, $promo->harga_obat - ($promo->harga_obat * $promo->diskon_persen / 100));
                                @endphp
                                <div class="promo-item">
                                    <div>
                                        <strong>{{ $promo->nama_obat }}</strong>
                                        <span>Rp {{ number_format($hargaPromoHero,0,',','.') }}</span>
                                    </div>
                                    <div class="promo-badge">-{{ $promo->diskon_persen }}%</div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="promo-note">Aktifkan promo dari halaman admin untuk menampilkan diskon produk pilihan di sini.</p>
                    @endif
                 </div>
                </div>
         </header>

 artisan serve         <div class="main-content">
            <div class="section-title">
                <h2>Kategori produk</h2>
                    <div class="kategori-grid">
                        <div class="kategori-item">                        
                        <button class="kategori-ikon">
                            <a href="{{ route('home.kategori','Obat umum') }}" class="tombol-bulat">
                                <i class="fa-solid fa-capsules"></i>
                            </a>
                            <p>Obat umum</p>
                        </button>
                        </div>
                        
                        <div class="kategori-item">
                        <button class="kategori-ikon">
                            <a href="{{ route('home.kategori','Vitamin') }}" class="tombol-bulat">
                                <i class="fa-regular fa-heart"></i>
                            </a>
                            <p>Vitamin</p>
                        </button>
                        </div>
                        
                        <div class="kategori-item">
                        <button class="kategori-ikon">
                            <a href="{{ route('home.kategori','Obat demam') }}" class="tombol-bulat">
                                <i class="fa-solid fa-temperature-half"></i>
                            </a>
                            <p>Obat demam</p>
                        </button>
                        </div>

                           <div class="kategori-item">
                        <button class="kategori-ikon">
                            <a href="{{ route('home.kategori','perawatan luka') }}" class="tombol-bulat">
                                <i class="fa-solid fa-bandage"></i>
                            </a>
                            <p>Perawatan luka</p>
                        </button>
                        </div>

                        <div class="kategori-item">
                        <button class="kategori-ikon">
                            <a href="{{ route('home.kategori','Obat anak') }}" class="tombol-bulat">
                                <i class="fa-solid fa-baby"></i>
                            </a>
                            <p>Obat anak</p>
                        </button>
                        </div>

                        <div class="kategori-item">
                        <button class="kategori-ikon">
                            <a href="{{ route('home.kategori','Obat batuk') }}" class="tombol-bulat">
                                <i class="fa-solid fa-pills"></i>
                            </a>
                            <p>Obat batuk</p>
                        </button>
                    </div>

                    </div>
                </div>
            </div>
        </div>
         </div>
       

         <h2 class="section-title" style="margin :30px 0 15px 90px; font font-family: sans serif; font-size:1.1rem; font-weigth:600;">Semua Produk</h2>
         <div class="produk-grid" style=" display: grid; grid-template-columns: repeat(5, 1fr); gap: 20px; padding-bottom: 30px;">
            @forelse($produkTerlaris as $obat)
    @php
        $diskonPersen = (int) ($obat->diskon_persen ?? 0);
        $promoAktif = !empty($obat->promo_aktif) && $diskonPersen > 0;
        $hargaPromo = $promoAktif
            ? max(0, $obat->harga_obat - ($obat->harga_obat * $diskonPersen / 100))
            : $obat->harga_obat;
    @endphp
    <div class="produk-card" style="background-color: #ffffff; border-radius: 8px; border: 1px solid #e2e8f0; overflow: hidden; display: flex; flex-direction: column; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02); transition: transform 0.2s, box-shadow 0.2s;">
        <div class="produk-image">
            @if($promoAktif)
                <span class="produk-diskon-badge">Diskon {{ $diskonPersen }}%</span>
            @endif
            @if(!empty($obat->foto_obat))
                <img src="{{ route('produk.foto', $obat->id_obat) }}" alt="{{ $obat->nama_obat }}">
            @else
                <i class="fa-solid fa-capsules"></i>
            @endif
        </div>
        <div class="produk-info" style="padding: 12px; display: flex; flex-direction: column; flex-grow: 1;">
        
            <h3 class="produk-nama" style="font-family: sans-serif; font-size: 0.85rem; font-weight: 600; color: #1e293b; margin-bottom: 4px;">{{ $obat->nama_obat }}</h3>
            @if($promoAktif)
                <span style="width: fit-content; background: #ffedd5; color: #ea580c; padding: 3px 8px; border-radius: 999px; font-size: 0.7rem; font-weight: 700; margin-bottom: 8px;">Promo {{ $diskonPersen }}%</span>
            @endif
            <p  style="font-family: sans-serif;font-size: 0.75rem; color: #64748b; margin-bottom: 12px;">Stok tersedia :{{ $obat->kategori ?? 'obat umum'}}</p>
            <p class="produk-kategori" style="font-family: sans-serif;font-size: 0.75rem; color: #64748b; margin-bottom: 12px;">Stok tersedia :{{ $obat->stok }}pcs</p>
            <div class="produk-footer" style="display: flex; justify-content: space-between; align-items: center; margin-top: auto;">
                <span class="produk-harga" style="font-family: sans-serif; font-size: 0.85rem; font-weight: 600; color: #009688;">
                    @if($promoAktif)
                        <span class="harga-asli">Rp {{ number_format($obat->harga_obat,0,',','.') }}</span>
                        Rp {{ number_format($hargaPromo,0,',','.') }}
                        <div class="label-hemat">Hemat Rp {{ number_format($obat->harga_obat - $hargaPromo,0,',','.') }}</div>
                    @else
                        Rp {{ number_format($obat->harga_obat,0,',','.') }}
                    @endif
                </span>
                <form action="{{ route('keranjang.tambah', $obat->id_obat) }}" method="POST" style="margin: 0;">
                    @csrf
                    <button type="submit" class="btn-tambah" style="width: 28px; height: 28px; background-color: #009688; color: #ffffff; border: none; border-radius: 4px; font-size: 1rem; font-weight: 600; display:flex; align-items:center; justify-content: center; cursor: pointer;">+</button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <p style="color: #94a3b8; text-align: center; grid-column: span 5; font-size: 0.85rem; padding:20px0;">maaf, belum ada produk tersedia hari ini</p>
    @endforelse
         </div>
<!-- --- MODAL MULTI-STEP UPLOAD RESEP --- -->
<div id="modal-resep" class="resep-modal">
    <div class="resep-dialog">
        <div class="resep-header">
            <div>
                <div class="resep-kicker"><i class="fa-solid fa-file-medical"></i> Resep dokter</div>
                <h3 class="resep-title">Unggah Resep</h3>
                <p class="resep-subtitle">Unggah foto resep, lalu apoteker akan mengonfirmasi resep pada pesanan aktif terbaru Anda.</p>
            </div>
            <button type="button" class="resep-close" onclick="tutupModal()" aria-label="Tutup modal resep">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form id="form-resep-multi" class="resep-body" action="{{ route('resep.upload') }}" method="POST" enctype="multipart/form-data">
            @csrf

            @if(session('resep_success'))
                <div class="resep-alert resep-alert-success">
                    <i class="fa-solid fa-circle-check"></i>
                    <span>{{ session('resep_success') }}</span>
                </div>
            @endif

            @if(session('resep_error'))
                <div class="resep-alert resep-alert-error">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <span>{{ session('resep_error') }}</span>
                </div>
            @endif

            @if($errors->has('id_pesanan') || $errors->has('foto_resep') || $errors->has('catatan'))
                <div class="resep-alert resep-alert-error">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <span>{{ $errors->first('id_pesanan') ?: ($errors->first('foto_resep') ?: $errors->first('catatan')) }}</span>
                </div>
            @endif

            <div class="resep-stepper" aria-hidden="true">
                <div id="step-dot-1" class="resep-dot active">1</div>
                <div id="line-1" class="resep-line"></div>
                <div id="step-dot-2" class="resep-dot">2</div>
                <div id="line-2" class="resep-line"></div>
                <div id="step-dot-3" class="resep-dot">3</div>
            </div>

            @if($pesananUploadResep->isEmpty())
                <div class="resep-alert resep-alert-error">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <span>Buat pesanan terlebih dahulu dari keranjang, lalu unggah resep untuk pesanan tersebut.</span>
                </div>
            @endif

            <div id="html-step-1">
                <h4 class="resep-step-title">Pilih file resep</h4>
                <p class="resep-step-copy">Ambil foto langsung dari kamera atau pilih gambar/PDF yang sudah tersimpan.</p>

                <div class="resep-upload-grid">
                    <button type="button" class="resep-upload-option" onclick="bukaKameraResep()">
                        <input type="file" id="camera-file-input" accept="image/*" capture="environment" hidden onchange="keLangkahDua(this)">
                        <span class="resep-upload-icon"><i class="fa-solid fa-camera"></i></span>
                        <strong>Ambil Foto</strong>
                        <span>Buka kamera perangkat</span>
                    </button>

                    <label class="resep-upload-option" id="box-galeri">
                        <input type="file" id="main-file-input" accept="image/*,.pdf" hidden onchange="keLangkahDua(this)">
                        <span class="resep-upload-icon"><i class="fa-solid fa-upload"></i></span>
                        <strong>Pilih File</strong>
                        <span>Gambar atau PDF</span>
                    </label>
                </div>

                <div id="camera-resep-box" class="resep-camera">
                    <video id="camera-resep-video" autoplay playsinline></video>
                    <canvas id="camera-resep-canvas" hidden></canvas>
                    <div class="resep-camera-actions">
                        <button type="button" class="resep-btn resep-btn-danger" onclick="tutupKameraResep()">
                            <i class="fa-solid fa-xmark"></i> Batal
                        </button>
                        <button type="button" class="resep-btn resep-btn-primary" onclick="ambilFotoResep()">
                            <i class="fa-solid fa-camera"></i> Ambil Foto
                        </button>
                    </div>
                </div>
            </div>

            <div id="html-step-2" style="display: none;">
                <h4 class="resep-step-title">Pratinjau dan catatan</h4>
                <p class="resep-step-copy">Tambahkan catatan singkat bila ada permintaan khusus untuk apoteker.</p>

                <div class="resep-preview-box">
                    <img id="preview-gambar" alt="Pratinjau Resep">
                    <div id="preview-file"></div>
                </div>

                <div class="resep-field">
                    <label for="catatan-resep">Catatan Tambahan</label>
                    <textarea id="catatan-resep" class="resep-textarea" name="catatan" placeholder="Contoh: Tebus setengah resep saja, sertakan sendok takar...">{{ old('catatan') }}</textarea>
                </div>

                <div class="resep-actions">
                    <button type="button" class="resep-btn resep-btn-secondary" onclick="kembaliKeStepSatu()">
                        <i class="fa-solid fa-arrow-left"></i> Kembali
                    </button>
                    <button type="button" class="resep-btn resep-btn-primary" onclick="keLangkahTiga()">
                        Lanjut <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </div>
            </div>

            <div id="html-step-3" style="display: none;">
                <div class="resep-confirm">
                    <i class="fa-solid fa-check"></i>
                    <h4>Siap Dikirim</h4>
                    <p>Resep akan masuk ke daftar pesanan admin untuk diperiksa sebelum pembayaran.</p>
                </div>

                <div class="resep-actions">
                    <button type="button" class="resep-btn resep-btn-secondary" onclick="kembaliKeStepDua()">
                        <i class="fa-solid fa-arrow-left"></i> Kembali
                    </button>
                    <button type="submit" class="resep-btn resep-btn-accent" {{ $pesananUploadResep->isEmpty() ? 'disabled' : '' }}>
                        <i class="fa-solid fa-paper-plane"></i> Kirim Resep
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
 <!-- --- POP-UP MODAL GABUNGAN (LOGIN & REGISTER) --- -->
<div id="modal-auth" style="position: fixed; top: 0; bottom: 0; left: 0; right: 0; background: rgba(0,0,0,0.6); display: none; align-items: center; justify-content: center; z-index: 99999;">
    
    <div style="background: #fff; padding: 35px; border-radius: 12px; width: 420px; position: relative; text-align: center; box-shadow: 0 4px 25px rgba(0,0,0,0.2);">
        
        <!-- Tombol Tutup Silang (X) di Pojok Kanan Atas -->
        <a href="#" onclick="tutupModalAuth()" style="position: absolute; top: 15px; right: 20px; font-size: 26px; font-weight: bold; text-decoration: none; color: #94a3b8; line-height: 1;">&times;</a>
        
        <!-- Logo Icon Medis -->
        <div style="font-size: 2.5rem; margin-bottom: 10px;">🧬</div>

        <!-- ================= FORM 1: LOGIN ================= -->
        <div id="box-login">
            <h3 style="font-size: 1.3rem; color: #009688; margin-bottom: 5px; font-weight: 600; font-family: sans-serif;">Selamat Datang Kembali</h3>
            <p style="font-size: 0.8rem; color: #64748b; margin-bottom: 25px; font-family: sans-serif;">Silakan masuk ke akun Apotek Berva Anda</p>

            <!-- Alert Notifikasi atau Error Login -->
            @if(session('status_sukses') && ! session()->has('id_user'))
                <div style="background-color: #d1e7dd; color: #0f5132; padding: 10px; border-radius: 6px; margin-bottom: 15px; font-size: 0.8rem; text-align: left; font-family: sans-serif;">
                    {{ session('status_sukses') }}
                </div>
            @endif
            @if($errors->has('loginError'))
                <div style="background-color: #fee2e2; color: #dc2626; padding: 10px; border-radius: 6px; margin-bottom: 15px; font-size: 0.8rem; text-align: left; font-family: sans-serif;">
                    {{ $errors->first('loginError') }}
                </div>
            @endif

            <form action="{{ route('login.proses') }}" method="POST" style="text-align: left;">
                @csrf
                <div style="margin-bottom: 15px;">
                    <label style="display: block; font-size: 0.8rem; font-weight: 500; margin-bottom: 6px; color: #334155; font-family: sans-serif;">Alamat Email</label>
                    <input type="email" name="username" required placeholder="Contoh: budi@gmail.com" value="{{ old('username') }}" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 0.85rem; outline: none;">
                </div>
                <div style="margin-bottom: 20px;">
                    <label style="display: block; font-size: 0.8rem; font-weight: 500; margin-bottom: 6px; color: #334155; font-family: sans-serif;">Kata Sandi</label>
                    <div style="position: relative;">
                        <input id="login-password" type="password" name="password" required placeholder="••••••••" style="width: 100%; padding: 10px 40px 10px 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 0.85rem; outline: none;">
                        <button type="button" onclick="togglePassword('login-password', this)" aria-label="Lihat / sembunyikan password" style="position: absolute; right: 8px; top: 50%; transform: translateY(-50%); border: 0; background: transparent; cursor: pointer; color: #64748b; font-size: 1rem; padding: 4px;">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" style="background-color: #009688; color: white; width: 100%; padding: 12px; border: none; border-radius: 6px; font-weight: 600; cursor: pointer; font-size: 0.9rem; font-family: sans-serif;">Masuk Sekarang</button>
            </form>
            <p style="font-size: 0.8rem; color: #64748b; margin-top: 20px; font-family: sans-serif;">Belum punya akun? <a href="javascript:void(0)" onclick="pindahKeRegister()" style="color: #ff5722; text-decoration: none; font-weight: 500;">Daftar disini</a></p>
        </div>

        <!-- ================= FORM 2: REGISTRASI ================= -->
        <div id="box-register" style="display: none;">
            <h3 style="font-size: 1.3rem; color: #009688; margin-bottom: 5px; font-weight: 600; font-family: sans-serif;">Daftar Akun Baru</h3>
            <p style="font-size: 0.8rem; color: #64748b; margin-bottom: 25px; font-family: sans-serif;">Lengkapi data diri Anda untuk menjadi pasien</p>

            @if($errors->has('registerError'))
                <div style="background-color: #fee2e2; color: #dc2626; padding: 10px; border-radius: 6px; margin-bottom: 15px; font-size: 0.8rem; text-align: left; font-family: sans-serif;">
                    {{ $errors->first('registerError') }}
                </div>
            @endif

            <form action="{{ route('register.proses') }}" method="POST" style="text-align: left;">
                @csrf
                <div style="margin-bottom: 12px;">
                    <label style="display: block; font-size: 0.8rem; font-weight: 500; margin-bottom: 5px; color: #334155; font-family: sans-serif;">Nama Lengkap</label>
                    <input type="text" name="nama" required placeholder="Contoh: Budi Santoso" value="{{ old('nama') }}" style="width: 100%; padding: 9px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 0.85rem; outline: none;">
                </div>
                <div style="margin-bottom: 12px;">
                    <label style="display: block; font-size: 0.8rem; font-weight: 500; margin-bottom: 5px; color: #334155; font-family: sans-serif;">Alamat Email</label>
                    <input type="email" name="email" required placeholder="Contoh: budi@gmail.com" value="{{ old('email') }}" style="width: 100%; padding: 9px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 0.85rem; outline: none;">
                </div>
                <div style="margin-bottom: 12px;">
                    <label style="display: block; font-size: 0.8rem; font-weight: 500; margin-bottom: 5px; color: #334155; font-family: sans-serif;">Nomor WhatsApp</label>
                    <input type="text" name="no_hp" placeholder="Contoh: 081234567890" value="{{ old('no_hp') }}" style="width: 100%; padding: 9px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 0.85rem; outline: none;">
                </div>
                <div style="margin-bottom: 20px;">
                    <label style="display: block; font-size: 0.8rem; font-weight: 500; margin-bottom: 5px; color: #334155; font-family: sans-serif;">Kata Sandi</label>
                    <div style="position: relative;">
                        <input id="register-password" type="password" name="password" required placeholder="Minimal 6 karakter" style="width: 100%; padding: 9px 40px 9px 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 0.85rem; outline: none;">
                        <button type="button" onclick="togglePassword('register-password', this)" aria-label="Lihat / sembunyikan password" style="position: absolute; right: 8px; top: 50%; transform: translateY(-50%); border: 0; background: transparent; cursor: pointer; color: #64748b; font-size: 1rem; padding: 4px;">
                            <i class="fa-regular fa-eye" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" style="background-color: #ff5722; color: white; width: 100%; padding: 12px; border: none; border-radius: 6px; font-weight: 600; cursor: pointer; font-size: 0.9rem; font-family: sans-serif;">Daftar Akun Sekarang</button>
            </form>
            <p style="font-size: 0.8rem; color: #64748b; margin-top: 20px; font-family: sans-serif;">Sudah punya akun? <a href="javascript:void(0)" onclick="pindahKeLogin()" style="color: #009688; text-decoration: none; font-weight: 500;">Masuk disini</a></p>
        </div>

    </div>
</div>
</div>
@php
    $shouldOpenLoginModal = $errors->has('loginError') || (session('status_sukses') && ! session()->has('id_user'));
    $shouldOpenResepModal = session()->has('resep_success')
        || session()->has('resep_error')
        || $errors->has('id_pesanan')
        || $errors->has('foto_resep')
        || $errors->has('catatan');
@endphp
<script>
    const modalAuth = document.getElementById('modal-auth');
    const modalResep = document.getElementById('modal-resep');
    let streamKameraResep = null;

    function aturModalDariHash() {
        if (window.location.hash === '#modal-auth') {
            modalAuth.style.display = 'flex';
            modalResep.style.display = 'none';
        } else if (window.location.hash === '#modal-resep') {
            modalResep.style.display = 'flex';
            modalAuth.style.display = 'none';
        }
    }

    window.addEventListener('hashchange', aturModalDariHash);
    aturModalDariHash();

    // Menahan modal agar tetap terbuka jika membawa error validasi dari backend Laravel
    if(window.location.hash === '#modal-auth' || {{ $shouldOpenLoginModal ? 'true' : 'false' }}) {
        modalAuth.style.display = 'flex';
        pindahKeLogin();
    } else if ({{ $errors->has('registerError') ? 'true' : 'false' }}) {
        modalAuth.style.display = 'flex';
        pindahKeRegister();
    } else if ({{ $shouldOpenResepModal ? 'true' : 'false' }}) {
        modalResep.style.display = 'flex';
    }

    function tutupModalAuth() {
        modalAuth.style.display = 'none';
        window.location.hash = '#';
    }

    function tutupModal() {
        modalResep.style.display = 'none';
        kembaliKeStepSatu();
        window.location.hash = '#';
    }

    function pindahKeRegister() {
        document.getElementById('box-login').style.display = 'none';
        document.getElementById('box-register').style.display = 'block';
    }

    function pindahKeLogin() {
        document.getElementById('box-register').style.display = 'none';
        document.getElementById('box-login').style.display = 'block';
    }

    function aturLangkahResep(langkah) {
        document.getElementById('step-dot-1').classList.toggle('active', langkah >= 1);
        document.getElementById('step-dot-2').classList.toggle('active', langkah >= 2);
        document.getElementById('step-dot-3').classList.toggle('active', langkah >= 3);
        document.getElementById('line-1').classList.toggle('active', langkah >= 2);
        document.getElementById('line-2').classList.toggle('active', langkah >= 3);
    }

    async function bukaKameraResep() {
        const inputKamera = document.getElementById('camera-file-input');
        const video = document.getElementById('camera-resep-video');
        const boxKamera = document.getElementById('camera-resep-box');

        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            inputKamera.click();
            return;
        }

        try {
            tutupKameraResep();
            streamKameraResep = await navigator.mediaDevices.getUserMedia({
                video: { facingMode: { ideal: 'environment' } },
                audio: false
            });
            video.srcObject = streamKameraResep;
            boxKamera.style.display = 'block';
        } catch (error) {
            inputKamera.click();
        }
    }

    function tutupKameraResep() {
        if (streamKameraResep) {
            streamKameraResep.getTracks().forEach(track => track.stop());
            streamKameraResep = null;
        }

        const video = document.getElementById('camera-resep-video');
        const boxKamera = document.getElementById('camera-resep-box');

        if (video) {
            video.srcObject = null;
        }

        if (boxKamera) {
            boxKamera.style.display = 'none';
        }
    }

    function ambilFotoResep() {
        const video = document.getElementById('camera-resep-video');
        const canvas = document.getElementById('camera-resep-canvas');
        const inputKamera = document.getElementById('camera-file-input');

        if (!video.videoWidth || !video.videoHeight) {
            inputKamera.click();
            return;
        }

        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        canvas.getContext('2d').drawImage(video, 0, 0, canvas.width, canvas.height);

        canvas.toBlob(blob => {
            if (!blob) {
                inputKamera.click();
                return;
            }

            const file = new File([blob], `resep-${Date.now()}.jpg`, { type: 'image/jpeg' });
            const dataTransfer = new DataTransfer();
            dataTransfer.items.add(file);
            inputKamera.files = dataTransfer.files;
            tutupKameraResep();
            keLangkahDua(inputKamera);
        }, 'image/jpeg', 0.92);
    }

    // Fungsi Alur Perpindahan Antar Halaman Step
    function keLangkahDua(input) {
        if (input.files && input.files[0]) {
            document.querySelectorAll('#form-resep-multi input[type="file"]').forEach(fileInput => {
                fileInput.removeAttribute('name');
                if (fileInput !== input) {
                    fileInput.value = '';
                }
            });
            input.setAttribute('name', 'foto_resep');

            const file = input.files[0];
            const previewGambar = document.getElementById('preview-gambar');
            const previewFile = document.getElementById('preview-file');

            if (file.type.startsWith('image/')) {
                let reader = new FileReader();
                reader.onload = function(e) {
                    previewGambar.src = e.target.result;
                    previewGambar.style.display = 'inline-block';
                    previewFile.style.display = 'none';
                }
                reader.readAsDataURL(file);
            } else {
                previewGambar.removeAttribute('src');
                previewGambar.style.display = 'none';
                previewFile.textContent = file.name;
                previewFile.style.display = 'block';
            }

            // Pindah Tampilan Form
            document.getElementById('html-step-1').style.display = 'none';
            document.getElementById('html-step-2').style.display = 'block';
            aturLangkahResep(2);
        }
    }

    function keLangkahTiga() {
        document.getElementById('html-step-2').style.display = 'none';
        document.getElementById('html-step-3').style.display = 'block';
        aturLangkahResep(3);
    }

    function kembaliKeStepSatu() {
        tutupKameraResep();
        document.getElementById('html-step-3').style.display = 'none';
        document.getElementById('html-step-2').style.display = 'none';
        document.getElementById('html-step-1').style.display = 'block';
        document.querySelectorAll('#form-resep-multi input[type="file"]').forEach(fileInput => {
            fileInput.removeAttribute('name');
            fileInput.value = '';
        });
        document.getElementById('preview-gambar').removeAttribute('src');
        document.getElementById('preview-gambar').style.display = 'none';
        document.getElementById('preview-file').textContent = '';
        document.getElementById('preview-file').style.display = 'none';
        aturLangkahResep(1);
    }

    function kembaliKeStepDua() {
        document.getElementById('html-step-3').style.display = 'none';
        document.getElementById('html-step-2').style.display = 'block';
        aturLangkahResep(2);
    }

    function togglePassword(inputId, btnEl) {
        const input = document.getElementById(inputId);
        if (!input) return;

        const isPassword = input.type === 'password';
        input.type = isPassword ? 'text' : 'password';

        if (btnEl) {
            // ganti ikon eye (fa-eye / fa-eye-slash)
            const icon = btnEl.querySelector('i');
            if (icon) {
                if (isPassword) {
                    icon.classList.remove('fa-eye');
                    icon.classList.add('fa-eye-slash');
                } else {
                    icon.classList.remove('fa-eye-slash');
                    icon.classList.add('fa-eye');
                }
            }
        }
    }
</script>
</body>
</html>
