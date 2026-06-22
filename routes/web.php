<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\logincontroller;
use App\Http\Controllers\ProductImageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ResepController;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

Route::get('/', function (Request $request) {
    $query = DB::table('obat');

    if ($request->filled('cari')) {
        $cari = $request->cari;
        $query->where(function($q) use ($cari) {
            $q->where('nama_obat', 'like', "%$cari%")
              ->orWhere('kategori', 'like', "%$cari%")
              ->orWhere('deskripsi', 'like', "%$cari%");
        });
    }

    $produkTerlaris = Schema::hasTable('obat') 
        ? $query->orderBy('id_obat', 'desc')->get() 
        : collect();

    $promoMenarik = Schema::hasTable('obat') && Schema::hasColumn('obat', 'promo_aktif')
        ? DB::table('obat')
            ->where('promo_aktif', true)
            ->where('diskon_persen', '>', 0)
            ->orderByDesc('diskon_persen')
            ->limit(3)
            ->get()
        : collect();

    $pesananUploadResep = collect();

    if (session()->has('id_user') && Schema::hasTable('pesanan')) {
        $pesananUploadResep = DB::table('pesanan')
            ->where('id_user', session('id_user'))
            ->whereNotIn('status', ['selesai', 'ditolak', 'dibatalkan'])
            ->orderByDesc('tanggal_pesanan')
            ->orderByDesc('id_pesanan')
            ->limit(10)
            ->get();
    }

    return view('home', compact('produkTerlaris', 'promoMenarik', 'pesananUploadResep'));
});

// Route untuk Tamu (Hanya bisa diakses jika BELUM login)
Route::middleware(['guest.check'])->group(function () {
    Route::get('/login', function () {
        return redirect('/#modal-auth');
    })->name('login');
    Route::post('/proses-login', [logincontroller::class, 'loginProses'])->name('login.proses');
    Route::post('/proses-daftar', [logincontroller::class, 'registerProses'])->name('register.proses');
});

// Route Publik yang bisa diakses tanpa login
Route::get('/keranjang', [CartController::class, 'index'])->name('keranjang.index');
Route::get('/produk/{id}/foto', [ProductImageController::class, 'show'])->name('produk.foto');
Route::get('/kategori/{nama_kategori}', function ($nama_kategori) {
    $daftarObat = Schema::hasTable('obat')
        ? DB::table('obat')->where('kategori', $nama_kategori)->get()
        : collect();

    return view('kategori', compact('daftarObat', 'nama_kategori'));
})->name('home.kategori');

// Kelompok Route yang WAJIB LOGIN (User & Admin)
Route::middleware(['auth.check'])->group(function () {
    Route::post('/logout', [logincontroller::class, 'logout'])->name('logout');
    Route::get('/profil', [ProfileController::class, 'show'])->name('profil.show');
    Route::post('/profil', [ProfileController::class, 'update'])->name('profil.update');

    // Fitur Transaksi Pengguna
    Route::post('/upload-resep', [ResepController::class, 'store'])->name('resep.upload');
    Route::post('/keranjang/tambah/{id}', [CartController::class, 'add'])->name('keranjang.tambah');
    Route::post('/keranjang/update', [CartController::class, 'update'])->name('keranjang.update');
    Route::post('/keranjang/hapus', [CartController::class, 'remove'])->name('keranjang.hapus');
    Route::post('/keranjang/kosongkan', [CartController::class, 'clear'])->name('keranjang.kosongkan');
    Route::get('/checkout', [CartController::class, 'checkout'])->name('checkout');
    Route::post('/checkout/proses', [CartController::class, 'processCheckout'])->name('checkout.proses');
    Route::get('/pembayaran/{id}', [CartController::class, 'payment'])->name('pembayaran.show');
    Route::post('/pembayaran/{id}', [CartController::class, 'processPayment'])->name('pembayaran.proses');

    // Kelompok Route KHUSUS ADMIN
    Route::middleware(['admin.check'])->group(function () {
        Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');
        Route::get('/produk', [AdminController::class, 'obat'])->name('admin.obat');
        Route::get('/pesanan', [AdminController::class, 'pesanan'])->name('admin.pesanan');
        Route::post('/pesanan/{id}/setujui', [AdminController::class, 'setujuiPesanan'])->name('admin.pesanan.setujui');
        Route::post('/pesanan/{id}/tolak', [AdminController::class, 'tolakPesanan'])->name('admin.pesanan.tolak');
        Route::post('/pesanan/{id}/konfirmasi-pembayaran', [AdminController::class, 'konfirmasiPembayaran'])->name('admin.pesanan.konfirmasi-pembayaran');
        Route::post('/pesanan/{id}/status-pembayaran', [AdminController::class, 'ubahStatusPembayaran'])->name('admin.pesanan.status-pembayaran');
        Route::get('/pesanan/{id}/bukti-pembayaran', [AdminController::class, 'buktiPembayaran'])->name('admin.pesanan.bukti');
        Route::get('/pesanan/{id}/resep', [AdminController::class, 'resepPesanan'])->name('admin.pesanan.resep');
        Route::post('/pesanan/{id}/status', [AdminController::class, 'ubahStatusPesanan'])->name('admin.pesanan.status');
        Route::get('/stok', [AdminController::class, 'stok'])->name('admin.stok');
        Route::post('/stok/{id}/sesuaikan', [AdminController::class, 'sesuaikanStok'])->name('admin.stok.sesuaikan');
        Route::get('/stok/cetak/laporan', [AdminController::class, 'cetakStok'])->name('admin.stok.cetak');
        Route::post('/produk/simpan', [AdminController::class, 'simpanObat'])->name('admin.produk.simpan');
        Route::put('/produk/update/{id}', [AdminController::class, 'updateObat'])->name('admin.produk.update');
        Route::delete('/produk/{id}', [AdminController::class, 'hapusObat'])->name('admin.produk.hapus');
    });
});
