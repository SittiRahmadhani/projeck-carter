@extends('layouts.app')

@section('content')

<style>
    .cart-page .cart-title { color: #0f766e; }
    .cart-page .cart-card {
        border: 1px solid #ccfbf1 !important;
        border-radius: 12px;
        box-shadow: 0 8px 22px rgba(15, 118, 110, 0.08) !important;
    }
    .cart-page .cart-image {
        background: #ecfdf5;
        border: 1px solid #ccfbf1;
    }
    .cart-page .cart-price { color: #0f766e !important; }
    .cart-page .discount-badge {
        background: #ffedd5;
        color: #ea580c;
        border: 1px solid #fed7aa;
    }
    .cart-page .category-badge {
        background: #e0f2f1;
        color: #0f766e;
        border: 1px solid #99f6e4;
    }
    .cart-page .btn-refresh {
        background: #0f766e !important;
        border-color: #0f766e !important;
    }
    .cart-page .summary-card {
        border: 1px solid #99f6e4 !important;
        border-radius: 12px;
        background: linear-gradient(180deg, #ffffff 0%, #f0fdfa 100%);
        box-shadow: 0 10px 28px rgba(15, 118, 110, 0.12) !important;
    }
    .cart-page .checkout-btn {
        background: #ff5722 !important;
        border-color: #ff5722 !important;
        color: #ffffff !important;
    }
    .cart-page .checkout-btn:hover {
        background: #e64a19 !important;
        border-color: #e64a19 !important;
    }
</style>

<div class="row g-4 cart-page">
    <div class="col-12">
        <h2 class="h4 fw-bold mb-3 cart-title">Keranjang Belanja</h2>
    </div>

    <!-- Daftar Produk: col-12 di HP/Tablet, col-lg-8 di Desktop -->
    <div class="col-12 col-lg-8">
        @forelse($cart as $id => $item)
            <div class="card mb-3 shadow-sm border-0 overflow-hidden cart-card">
                <div class="card-body">
                    <div class="row align-items-center g-3">
                        <!-- Gambar dengan ratio agar tetap kotak (square) -->
                        <div class="col-4 col-sm-3 col-md-2">
                            <div class="ratio ratio-1x1 rounded-3 overflow-hidden cart-image">
                                <img src="{{ $item['foto'] ? asset('storage/'.$item['foto']) : 'https://via.placeholder.com/150' }}" 
                                     class="object-fit-cover" alt="{{ $item['nama'] }}">
                            </div>
                        </div>
                        <!-- Detail: col-8 di HP -->
                        <div class="col-8 col-sm-9 col-md-10">
                            <div class="d-flex justify-content-between">
                                <h6 class="fw-bold mb-1 text-truncate">{{ $item['nama'] }}</h6>
                                <form action="{{ route('keranjang.hapus') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $id }}">
                                    <button type="submit" class="btn btn-sm text-danger p-0"><i class="bi bi-x-circle"></i></button>
                                </form>
                            </div>
                            <p class="text-muted small mb-2"><span class="badge fw-normal category-badge">{{ $item['kategori'] }}</span></p>
                            <div class="d-flex justify-content-between align-items-end flex-wrap">
                                <span class="fw-bold fs-5 cart-price">
                                    @if(($item['diskon_persen'] ?? 0) > 0)
                                        <span class="badge d-block mb-1 discount-badge" style="width: fit-content;">Diskon {{ $item['diskon_persen'] }}%</span>
                                        <small class="text-muted text-decoration-line-through d-block">Rp {{ number_format($item['harga_asli'] ?? $item['harga'], 0, ',', '.') }}</small>
                                    @endif
                                    Rp {{ number_format($item['harga'], 0, ',', '.') }}
                                </span>
                                <form action="{{ route('keranjang.update') }}" method="POST" class="d-flex align-items-center">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $id }}">
                                    <div class="input-group input-group-sm" style="width: 110px;">
                                        <input type="number" name="jumlah" value="{{ $item['jumlah'] }}" min="1" 
                                               class="form-control text-center px-1" style="border-radius: 6px 0 0 6px;">
                                        <button type="submit" class="btn btn-primary px-2 btn-refresh" style="border-radius: 0 6px 6px 0;"><i class="bi bi-arrow-repeat"></i></button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-5 bg-white rounded-3 shadow-sm">
                <i class="bi bi-cart-x display-4 text-muted"></i>
                <p class="mt-3">Keranjang kosong.</p>
                <a href="/" class="btn btn-primary btn-sm">Belanja Sekarang</a>
            </div>
        @endforelse
    </div>

    <!-- Ringkasan: col-12 di HP, col-lg-4 di Desktop (Akan sticky di Desktop) -->
    <div class="col-12 col-lg-4">
        <div class="card shadow-sm p-3 sticky-top summary-card" style="top: 90px;">
            <h5 class="fw-bold mb-3 small text-uppercase text-muted">Ringkasan Pesanan</h5>
            <div class="d-flex justify-content-between mb-3">
                <span>Total Pembayaran</span>
                <span class="fw-bold h5 mb-0 cart-price">Rp {{ number_format($total, 0, ',', '.') }}</span>
            </div>
            <a href="{{ route('checkout') }}" class="btn w-100 py-2 fw-bold checkout-btn {{ empty($cart) ? 'disabled' : '' }}">
                Checkout
            </a>
        </div>
    </div>
</div>
@endsection
