<?php

namespace App\Http\Controllers;

use App\Services\OrderWorkflowService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use InvalidArgumentException;

class CartController extends Controller
{
    // Menampilkan isi keranjang
    public function index()
    {
        $cart = $this->sinkronkanHargaKeranjang(session()->get('cart', []));
        session()->put('cart', $cart);

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['harga'] * $item['jumlah'];
        }

        return view('pembeli.keranjang', compact('cart', 'total'));
    }

    // Tambah obat ke keranjang
    public function add($id)
    {
        $obat = DB::table('obat')->where('id_obat', $id)->first();

        if (! $obat) {
            return redirect()->back()->with('error', 'Produk tidak ditemukan!');
        }

        if ($obat->stok < 1) {
            return redirect()->back()->with('error', 'Stok produk sedang habis.');
        }

        $cart = session()->get('cart', []);
        $hargaFinal = $this->hargaSetelahDiskon($obat);
        $diskonPersen = (int) ($obat->diskon_persen ?? 0);

        // Jika produk sudah ada di keranjang, tambah jumlahnya
        if (isset($cart[$id])) {
            if ($cart[$id]['jumlah'] >= $obat->stok) {
                return redirect()->back()->with('error', 'Jumlah di keranjang sudah mencapai stok tersedia.');
            }

            $cart[$id]['harga'] = $hargaFinal;
            $cart[$id]['harga_asli'] = $obat->harga_obat;
            $cart[$id]['diskon_persen'] = ! empty($obat->promo_aktif) ? $diskonPersen : 0;
            $cart[$id]['jumlah']++;
        } else {
            // Jika belum ada, masukkan data baru
            $cart[$id] = [
                'nama' => $obat->nama_obat,
                'jumlah' => 1,
                'harga' => $hargaFinal,
                'harga_asli' => $obat->harga_obat,
                'diskon_persen' => ! empty($obat->promo_aktif) ? $diskonPersen : 0,
                'foto' => $obat->foto_obat ?? null,
                'kategori' => $obat->kategori ?? 'obat umum',
            ];
        }

        session()->put('cart', $cart);

        return redirect()->back()->with('sukses', 'Obat berhasil ditambahkan ke keranjang!');
    }

    // Update jumlah di halaman keranjang
    public function update(Request $request)
    {
        $request->validate([
            'id' => 'required',
            'jumlah' => 'required|integer|min:1',
        ]);

        if ($request->id && $request->jumlah) {
            $cart = session()->get('cart', []);
            $cart[$request->id]['jumlah'] = $request->jumlah;
            session()->put('cart', $cart);
            session()->flash('sukses', 'Keranjang berhasil diperbarui');
        }

        return redirect()->route('keranjang.index');
    }

    // Hapus satu item
    public function remove(Request $request)
    {
        if ($request->id) {
            $cart = session()->get('cart', []);
            if (isset($cart[$request->id])) {
                unset($cart[$request->id]);
                session()->put('cart', $cart);
            }
            session()->flash('sukses', 'Produk berhasil dihapus dari keranjang');
        }

        return redirect()->route('keranjang.index');
    }

    // Kosongkan keranjang setelah checkout
    public function clear()
    {
        session()->forget('cart');

        return redirect()->route('keranjang.index')->with('sukses', 'Keranjang dikosongkan.');
    }

    public function checkout()
    {
        $cart = $this->sinkronkanHargaKeranjang(session()->get('cart', []));
        session()->put('cart', $cart);

        if (empty($cart)) {
            return redirect()->route('keranjang.index')->with('error', 'Keranjang masih kosong.');
        }

        $total = $this->hitungTotal($cart);
        $user = DB::table('user')->where('id', session('id_user'))->first();

        return view('pembeli.checkout', compact('cart', 'total', 'user'));
    }

    public function processCheckout(Request $request)
    {
        $cart = $this->sinkronkanHargaKeranjang(session()->get('cart', []));
        session()->put('cart', $cart);

        if (empty($cart)) {
            return redirect()->route('keranjang.index')->with('error', 'Keranjang masih kosong.');
        }

        $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'alamat' => 'required|string|max:500',
            'no_hp' => 'required|string|max:30',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
        ]);

        foreach ($cart as $idObat => $item) {
            $obat = DB::table('obat')->where('id_obat', $idObat)->first();

            if (! $obat) {
                return redirect()->route('keranjang.index')->with('error', 'Produk '.$item['nama'].' tidak ditemukan.');
            }

            if ($obat->stok < $item['jumlah']) {
                return redirect()->route('keranjang.index')->with('error', 'Stok '.$item['nama'].' tidak mencukupi.');
            }
        }

        $idPesanan = DB::transaction(function () use ($cart, $request) {
            $total = $this->hitungTotal($cart);
            
            $idPesanan = DB::table('pesanan')->insertGetId([
                'id_user' => session('id_user', 1),
                'tanggal_pesanan' => now()->toDateString(),
                'status' => 'menunggu validasi',
                'nama_pelanggan' => $request->nama_pelanggan,
                'alamat' => $request->alamat,
                'latitude_pengantaran' => $request->latitude,
                'longitude_pengantaran' => $request->longitude,
                'no_hp' => $request->no_hp,
                'total_harga' => $total,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($cart as $idObat => $item) {
                DB::table('detail_pemesanan')->insert([
                    'id_pesanan' => $idPesanan,
                    'id_obat' => $idObat,
                    'jumlah' => $item['jumlah'],
                    'subtotal' => $item['harga'] * $item['jumlah'],
                ]);

            }

            DB::table('riwayat_status_pesanan')->insert([
                'id_pesanan' => $idPesanan,
                'status_lama' => null,
                'status_baru' => 'menunggu validasi',
                'catatan' => 'Pesanan dibuat oleh pelanggan.',
                'diubah_oleh' => session('id_user'),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return $idPesanan;
        });

        DB::table('user')->where('id', session('id_user'))->update([
            'alamat' => $request->alamat,
            'no_hp' => $request->no_hp,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'updated_at' => now(),
        ]);

        session()->forget('cart');

        return redirect()->route('pembayaran.show', $idPesanan)->with('sukses', 'Pesanan berhasil dibuat dan menunggu validasi admin.');
    }

    public function payment($id)
    {
        $pesanan = DB::table('pesanan')->where('id_pesanan', $id)->first();

        if (! $pesanan) {
            return redirect('/')->with('error', 'Pesanan tidak ditemukan.');
        }

        if (! $this->bolehAksesPesanan($pesanan)) {
            return redirect('/')->with('error', 'Anda tidak memiliki akses ke pesanan ini.');
        }

        $detailPesanan = DB::table('detail_pemesanan')
            ->join('obat', 'detail_pemesanan.id_obat', '=', 'obat.id_obat')
            ->where('detail_pemesanan.id_pesanan', $id)
            ->select('detail_pemesanan.*', 'obat.nama_obat', 'obat.harga_obat')
            ->get();

        $total = $detailPesanan->sum('subtotal');
        $pembayaran = DB::table('pembayaran')->where('id_pesanan', $id)->first();
        $riwayatStatus = DB::table('riwayat_status_pesanan')
            ->where('id_pesanan', $id)
            ->orderBy('created_at')
            ->get();

        return view('pembeli.pembayaran', compact('pesanan', 'detailPesanan', 'total', 'pembayaran', 'riwayatStatus'));
    }

    public function processPayment(Request $request, $id)
    {
        $request->validate([
            'metode' => 'required|string|in:tf,wa,cod',
            'bukti_bayar' => 'required_if:metode,tf|nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $pesanan = DB::table('pesanan')->where('id_pesanan', $id)->first();

        if (! $pesanan) {
            return redirect('/')->with('error', 'Pesanan tidak ditemukan.');
        }

        if (! $this->bolehAksesPesanan($pesanan)) {
            return redirect('/')->with('error', 'Anda tidak memiliki akses ke pesanan ini.');
        }

        if (! in_array(strtolower($pesanan->status), ['disetujui', 'menunggu pembayaran'], true)) {
            return redirect()->route('pembayaran.show', $id)
                ->with('error', 'Pembayaran dapat dikirim setelah pesanan disetujui admin.');
        }

        $statusBayar = [
            'tf' => 'menunggu verifikasi transfer',
            'wa' => 'menunggu konfirmasi whatsapp',
            'cod' => 'menunggu konfirmasi cod',
        ];

        $statusPesanan = [
            'tf' => 'menunggu verifikasi pembayaran',
            'wa' => 'menunggu konfirmasi whatsapp',
            'cod' => 'menunggu pembayaran',
        ];

        $data = [
            'id_pesanan' => $id,
            'metode' => $request->metode,
            'status_bayar' => $statusBayar[$request->metode],
        ];

        if ($request->hasFile('bukti_bayar') && Schema::hasColumn('pembayaran', 'bukti_bayar')) {
            $data['bukti_bayar'] = $request->file('bukti_bayar')->store('bukti_bayar', 'public');
        }

        foreach (['created_at' => now(), 'updated_at' => now()] as $column => $value) {
            if (Schema::hasColumn('pembayaran', $column)) {
                $data[$column] = $value;
            }
        }

        DB::table('pembayaran')->updateOrInsert(
            ['id_pesanan' => $id],
            $data
        );

        try {
            app(OrderWorkflowService::class)->transition(
                (int) $id,
                $statusPesanan[$request->metode],
                'Pembayaran menunggu input status manual admin. Metode: '.$request->metode
            );
        } catch (InvalidArgumentException $exception) {
            return redirect()->route('pembayaran.show', $id)->with('error', $exception->getMessage());
        }

        return redirect()->route('pembayaran.show', $id)
            ->with('sukses', 'Data pembayaran berhasil dikirim. Status pembayaran akan diinput manual oleh admin.');
    }

    private function hitungTotal(array $cart): int|float
    {
        $total = 0;

        foreach ($cart as $item) {
            $total += $item['harga'] * $item['jumlah'];
        }

        return $total;
    }

    private function sinkronkanHargaKeranjang(array $cart): array
    {
        foreach ($cart as $id => $item) {
            $obat = DB::table('obat')->where('id_obat', $id)->first();

            if (! $obat) {
                continue;
            }

            $diskonPersen = (int) ($obat->diskon_persen ?? 0);

            $cart[$id]['nama'] = $obat->nama_obat;
            $cart[$id]['harga'] = $this->hargaSetelahDiskon($obat);
            $cart[$id]['harga_asli'] = $obat->harga_obat;
            $cart[$id]['diskon_persen'] = ! empty($obat->promo_aktif) ? $diskonPersen : 0;
            $cart[$id]['foto'] = $obat->foto_obat ?? null;
            $cart[$id]['kategori'] = $obat->kategori ?? ($item['kategori'] ?? 'obat umum');
        }

        return $cart;
    }

    private function hargaSetelahDiskon(object $obat): int|float
    {
        $harga = (float) $obat->harga_obat;
        $diskon = (int) ($obat->diskon_persen ?? 0);

        if (empty($obat->promo_aktif) || $diskon <= 0) {
            return $harga;
        }

        $diskon = min($diskon, 100);

        return max(0, $harga - ($harga * $diskon / 100));
    }

    private function bolehAksesPesanan(object $pesanan): bool
    {
        if (strtolower(session('role', '')) === 'admin') {
            return true;
        }

        return (int) $pesanan->id_user === (int) session('id_user');
    }
}
