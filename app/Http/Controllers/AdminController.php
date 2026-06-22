<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use App\Services\OrderWorkflowService;
use App\Services\StockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;
use RuntimeException;

class AdminController extends Controller
{
    /**
     * Menampilkan halaman dashboard admin dengan statistik dan pesanan terbaru.
     */
    public function index()
    {
        // Mengambil jumlah pesanan hari ini
        $pesananHariIni = DB::table('pesanan')
            ->whereDate('tanggal_pesanan', today())
            ->count();

        // Menghitung total transaksi dari semua detail pemesanan
        $totalTransaksi = DB::table('detail_pemesanan')->sum('subtotal');

        // Menghitung jumlah produk yang stoknya menipis (kurang dari 10)
        $stokMenipis = Obat::whereColumn('stok', '<=', 'stok_minimum')->count();

        // Menghitung total produk yang terdaftar
        $totalProduk = Obat::count();

        $jumlahPromoAktif = Obat::where('promo_aktif', true)
            ->where('diskon_persen', '>', 0)
            ->count();

        $promoAktif = Obat::where('promo_aktif', true)
            ->where('diskon_persen', '>', 0)
            ->orderByDesc('diskon_persen')
            ->limit(5)
            ->get();

        $pesananTerbaru = DB::table('pesanan')
            ->leftJoin('user', 'pesanan.id_user', '=', 'user.id')
            ->select(
                'pesanan.*',
                DB::raw("COALESCE(pesanan.nama_pelanggan, user.nama, 'Pelanggan') as nama"),
                'pesanan.total_harga'
            )
            ->orderBy('pesanan.tanggal_pesanan', 'desc')
            ->limit(3)
            ->get();

        // Mengirim data ke view admin.index
        return view('admin.index', compact(
            'pesananHariIni',
            'totalTransaksi',
            'stokMenipis',
            'totalProduk',
            'jumlahPromoAktif',
            'promoAktif',
            'pesananTerbaru'
        ));
    }

    /**
     * Menampilkan halaman utama tabel produk obat.
     */
    public function obat(Request $request)
    {
        $query = Obat::orderBy('id_obat', 'desc');

        // Cek jika ada parameter pencarian 'cari'
        if ($request->filled('cari')) {
            $cari = $request->cari;
            $query->where(function($q) use ($cari) {
                $q->where('nama_obat', 'like', "%$cari%")
                  ->orWhere('kategori', 'like', "%$cari%");
            });
        }

        $daftarObat = $query->paginate(10)->withQueryString();

        return view('admin.produk.index', compact('daftarObat'));
    }

    /**
     * PROSES MENYIMPAN DATA PRODUK BARU
     */

    // PROSES MENYIMPAN DATA PRODUK BARU
    public function simpanObat(Request $request)
    {

        // Validasi input form
        $request->validate([
            'nama_obat' => 'required|string|max:255', // Nama obat
            'kategori' => 'required|string', // Kategori obat (changed from kategori_obat for consistency)
            'harga' => 'required|numeric',
            'promo_aktif' => 'nullable|boolean',
            'diskon_persen' => 'nullable|integer|min:0|max:100',
            'stok' => 'required|numeric',
            'deskripsi' => 'nullable|string',
            'foto_obat' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $promoAktif = $request->boolean('promo_aktif');
        $diskonPersen = $promoAktif ? (int) $request->input('diskon_persen', 0) : 0;

        $namaFoto = null;
        if ($request->hasFile('foto_obat')) {
            $file = $request->file('foto_obat');
            $namaFoto = time().'_'.$file->getClientOriginalName();
            // Memindahkan file fisik gambar baru tersebut ke dalam folder storage/app/public/obat/
            Storage::disk('public')->putFileAs('obat', $file, $namaFoto);
        }
        // Menyimpan ke database menggunakan Eloquent
        Obat::create([
            'nama_obat' => $request->nama_obat,
            'kategori' => $request->kategori, // Using 'kategori' as per database column
            'harga_obat' => $request->harga,
            'promo_aktif' => $promoAktif,
            'diskon_persen' => $diskonPersen,
            'stok' => $request->stok,
            'deskripsi' => $request->deskripsi,
            'foto_obat' => $namaFoto,
        ]);

        return redirect('/produk')->with('sukses', 'Produk obat baru berhasil ditambahkan!');
    }

    /**
     * PROSES MENGHAPUS DATA PRODUK OBAT
     */
    public function hapusObat($id)
    {
        // 1. Cari data obat yang mau dihapus
        $obat = Obat::find($id);

        // 2. Cek apakah obat ditemukan
        if (! $obat) {
            return redirect('/produk')->with('error', 'Produk tidak ditemukan!');
        }

        // 3. Cek apakah ada file fotonya? Jika ada, hapus file fisiknya dari folder storage
        if ($obat->foto_obat) {
            Storage::disk('public')->delete('obat/'.$obat->foto_obat);
        }

        // 4. Setelah file fisik terhapus, baru hapus baris datanya dari tabel database
        $obat->delete();

        // 5. Redirect kembali dengan pesan sukses
        return redirect('/produk')->with('sukses', 'Produk obat dan fotonya berhasil dihapus!');
    }

    /**
     * Menampilkan semua data pesanan untuk halaman admin/pesanan.
     */
    public function pesanan()
    {
        $pesananTerbaru = DB::table('pesanan')
            ->leftJoin('user', 'pesanan.id_user', '=', 'user.id')
            ->leftJoin('pembayaran', 'pesanan.id_pesanan', '=', 'pembayaran.id_pesanan')
            ->select(
                'pesanan.*',
                'pembayaran.metode',
                'pembayaran.status_bayar',
                'pembayaran.bukti_bayar',
                DB::raw("COALESCE(pesanan.nama_pelanggan, user.nama, 'Pelanggan') as nama"),
                // Gunakan total_harga yang sudah tersimpan di tabel pesanan
                'pesanan.total_harga'
            )
            ->orderBy('pesanan.tanggal_pesanan', 'desc')
            ->get();

        // Return ke file blade khusus pesanan Anda
        return view('admin.pesanan.index', compact('pesananTerbaru'));
    }

    public function ubahStatusPesanan(Request $request, $id, OrderWorkflowService $workflow)
    {
        $request->validate([
            'status' => 'required|string|in:'.implode(',', OrderWorkflowService::STATUSES),
        ]);

        try {
            $workflow->transition((int) $id, $request->status, $request->catatan);
        } catch (InvalidArgumentException|RuntimeException $exception) {
            return redirect()->route('admin.pesanan')->with('error', $exception->getMessage());
        }

        return redirect()->route('admin.pesanan')->with('sukses', 'Status pesanan berhasil diperbarui.');
    }

    public function setujuiPesanan($id)
    {
        try {
            app(OrderWorkflowService::class)->transition((int) $id, 'disetujui', 'Pesanan disetujui admin.');
        } catch (InvalidArgumentException|RuntimeException $exception) {
            return redirect()->route('admin.pesanan')->with('error', $exception->getMessage());
        }

        return redirect()->route('admin.pesanan')->with('sukses', 'Pesanan disetujui dan stok telah dialokasikan.');
    }

    public function tolakPesanan(Request $request, $id)
    {
        $request->validate(['alasan_penolakan' => 'required|string|max:1000']);

        try {
            app(OrderWorkflowService::class)->transition((int) $id, 'ditolak', $request->alasan_penolakan);
        } catch (InvalidArgumentException|RuntimeException $exception) {
            return redirect()->route('admin.pesanan')->with('error', $exception->getMessage());
        }

        return redirect()->route('admin.pesanan')->with('sukses', 'Pesanan telah ditolak.');
    }

    public function konfirmasiPembayaran($id)
    {
        $pembayaran = DB::table('pembayaran')->where('id_pesanan', $id)->first();

        if (! $pembayaran) {
            return redirect()->route('admin.pesanan')->with('error', 'Data pembayaran belum dikirim pelanggan.');
        }

        try {
            app(OrderWorkflowService::class)->transition((int) $id, 'diproses', 'Pembayaran dikonfirmasi manual oleh admin.');
        } catch (InvalidArgumentException|RuntimeException $exception) {
            return redirect()->route('admin.pesanan')->with('error', $exception->getMessage());
        }

        DB::table('pembayaran')->where('id_pesanan', $id)->update([
            'status_bayar' => 'terverifikasi manual',
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.pesanan')->with('sukses', 'Pembayaran berhasil dikonfirmasi manual.');
    }

    public function ubahStatusPembayaran(Request $request, $id)
    {
        $request->validate([
            'status_bayar' => 'required|string|in:belum bayar,menunggu verifikasi transfer,menunggu konfirmasi whatsapp,menunggu konfirmasi cod,terverifikasi manual,gagal,dibatalkan',
        ]);

        $pembayaran = DB::table('pembayaran')->where('id_pesanan', $id)->first();

        if (! $pembayaran) {
            return redirect()->route('admin.pesanan')->with('error', 'Data pembayaran belum dikirim pelanggan.');
        }

        DB::table('pembayaran')->where('id_pesanan', $id)->update([
            'status_bayar' => $request->status_bayar,
            'updated_at' => now(),
        ]);

        if ($request->status_bayar === 'terverifikasi manual') {
            try {
                app(OrderWorkflowService::class)->transition((int) $id, 'diproses', 'Status pembayaran diinput manual: terverifikasi.');
            } catch (InvalidArgumentException|RuntimeException $exception) {
                return redirect()->route('admin.pesanan')->with('error', $exception->getMessage());
            }
        }

        return redirect()->route('admin.pesanan')->with('sukses', 'Status pembayaran berhasil diperbarui manual.');
    }

    /**
     * Menampilkan bukti pembayaran hanya untuk admin yang sudah login.
     */
    public function buktiPembayaran($id)
    {
        $pembayaran = DB::table('pembayaran')
            ->where('id_pesanan', $id)
            ->select('bukti_bayar')
            ->first();

        if (
            ! $pembayaran
            || empty($pembayaran->bukti_bayar)
            || ! Storage::disk('public')->exists($pembayaran->bukti_bayar)
        ) {
            return redirect()
                ->route('admin.pesanan')
                ->with('error', 'File bukti pembayaran tidak ditemukan.');
        }

        return Storage::disk('public')->response($pembayaran->bukti_bayar);
    }

    public function resepPesanan($id)
    {
        $fotoResep = DB::table('pesanan')->where('id_pesanan', $id)->value('foto_resep');

        if ($fotoResep && Storage::disk('public')->exists($fotoResep)) {
            return Storage::disk('public')->response($fotoResep);
        }

        $legacyPath = public_path('uploads/resep/'.basename((string) $fotoResep));

        abort_unless($fotoResep && is_file($legacyPath), 404);

        return response()->file($legacyPath);
    }

    public function stok()
    {
        $daftarObat = Obat::orderBy('stok')->paginate(15);
        $mutasiTerbaru = DB::table('stok_mutasi')
            ->join('obat', 'stok_mutasi.id_obat', '=', 'obat.id_obat')
            ->select('stok_mutasi.*', 'obat.nama_obat')
            ->orderByDesc('stok_mutasi.created_at')
            ->limit(10)
            ->get();

        return view('admin.stok.index', compact('daftarObat', 'mutasiTerbaru'));
    }

    public function sesuaikanStok(Request $request, $id)
    {
        $request->validate([
            'perubahan' => 'required|integer|not_in:0',
            'catatan' => 'required|string|max:500',
            'stok_minimum' => 'nullable|integer|min:0',
        ]);

        try {
            app(StockService::class)->adjust(
                (int) $id,
                (int) $request->perubahan,
                'penyesuaian',
                'admin',
                $request->catatan
            );

            if ($request->filled('stok_minimum')) {
                DB::table('obat')->where('id_obat', $id)->update(['stok_minimum' => $request->stok_minimum]);
            }
        } catch (RuntimeException $exception) {
            return redirect()->route('admin.stok')->with('error', $exception->getMessage());
        }

        return redirect()->route('admin.stok')->with('sukses', 'Stok berhasil disesuaikan.');
    }

    public function cetakStok()
    {
        $daftarObat = Obat::orderBy('nama_obat')->get();

        return view('admin.stok.cetak', compact('daftarObat'));
    }

    /**
     * PROSES MEMPERBARUI DATA PRODUK OBAT
     */
    public function updateObat(Request $request, $id)
    {
        // 1. Memvalidasi seluruh data inputan form edit yang dikirim oleh admin
        $request->validate([
            'nama_obat' => 'required|string|max:255',
            'kategori' => 'required|string',
            'harga' => 'required|numeric',
            'promo_aktif' => 'nullable|boolean',
            'diskon_persen' => 'nullable|integer|min:0|max:100',
            'stok' => 'required|numeric',
            'deskripsi' => 'nullable|string', // Deskripsi obat
            'foto_obat' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Foto obat
        ]);

        $promoAktif = $request->boolean('promo_aktif');
        $diskonPersen = $promoAktif ? (int) $request->input('diskon_persen', 0) : 0;

        // 2. Mencari data obat lama di database berdasarkan ID untuk mengecek apakah sebelumnya sudah ada foto
        $obat = Obat::find($id);

        // Cek apakah obat ditemukan
        if (! $obat) {
            return redirect('/produk')->with('error', 'Produk tidak ditemukan!');
        }

        // Menampung nama foto lama sebagai nilai default. Jika admin tidak upload foto baru, nama foto lama ini yang tetap dipakai
        $namaFoto = $obat->foto_obat;

        // 3. Memeriksa apakah admin mengunggah file foto baru di form edit
        if ($request->hasFile('foto_obat')) {

            // Jika obat sudah punya foto, hapus file foto fisik lamanya
            if ($obat->foto_obat) {
                Storage::disk('public')->delete('obat/'.$obat->foto_obat);
            }
            // Mengambil file gambar baru yang di-upload oleh admin
            $file = $request->file('foto_obat');
            // Membuat nama file baru yang unik (angka waktu timestamp + nama asli file gambar baru)
            $namaFoto = time().'_'.$file->getClientOriginalName();
            // Memindahkan file fisik gambar baru tersebut ke dalam folder laptop kamu: storage/app/public/obat/
            Storage::disk('public')->putFileAs('obat', $file, $namaFoto);
        }

        // 4. Menjalankan query UPDATE ke database menggunakan Eloquent
        $obat->update([
            // Mengubah kolom 'nama_obat' dengan data baru dari form
            'nama_obat' => $request->nama_obat,

            // Mengubah kolom 'kategori' dengan data baru dari dropdown select form
            'kategori' => $request->kategori,

            // Mengubah kolom 'harga_obat' dengan data angka baru dari form
            'harga_obat' => $request->harga,

            'promo_aktif' => $promoAktif,

            'diskon_persen' => $diskonPersen,

            // Mengubah kolom 'stok' dengan data angka baru dari form
            'stok' => $request->stok,

            // Mengubah kolom 'deskripsi' dengan teks baru dari textarea form
            'deskripsi' => $request->deskripsi,

            // Mengubah kolom 'foto_obat' dengan string nama foto (bisa nama baru, atau tetap nama lama jika tidak ganti gambar)
            'foto_obat' => $namaFoto,
        ]);

        // Mengarahkan kembali browser admin ke halaman tabel produk dengan membawa pesan sukses
        return redirect('/produk')->with('sukses', 'Data produk obat berhasil diperbarui!');
    }
}
