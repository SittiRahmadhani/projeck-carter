<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use RuntimeException;

class StockService
{
    public function adjust(int $idObat, int $jumlah, string $jenis, ?string $referensi = null, ?string $catatan = null): void
    {
        DB::transaction(function () use ($idObat, $jumlah, $jenis, $referensi, $catatan) {
            $obat = DB::table('obat')->where('id_obat', $idObat)->lockForUpdate()->first();

            if (! $obat) {
                throw new RuntimeException('Produk tidak ditemukan.');
            }

            $stokSesudah = $obat->stok + $jumlah;

            if ($stokSesudah < 0) {
                throw new RuntimeException("Stok {$obat->nama_obat} tidak mencukupi.");
            }

            DB::table('obat')->where('id_obat', $idObat)->update(['stok' => $stokSesudah]);
            DB::table('stok_mutasi')->insert([
                'id_obat' => $idObat,
                'jenis' => $jenis,
                'jumlah' => abs($jumlah),
                'stok_sebelum' => $obat->stok,
                'stok_sesudah' => $stokSesudah,
                'referensi' => $referensi,
                'catatan' => $catatan,
                'dibuat_oleh' => session('id_user'),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });
    }

    public function decreaseForOrder(int $idPesanan): void
    {
        $pesanan = DB::table('pesanan')->where('id_pesanan', $idPesanan)->lockForUpdate()->first();

        if (! $pesanan || $pesanan->stok_dikurangi) {
            return;
        }

        $detail = DB::table('detail_pemesanan')->where('id_pesanan', $idPesanan)->get();

        foreach ($detail as $item) {
            $this->adjust(
                (int) $item->id_obat,
                -((int) $item->jumlah),
                'keluar',
                'pesanan:'.$idPesanan,
                'Stok dikurangi saat pesanan disetujui.'
            );
        }

        DB::table('pesanan')->where('id_pesanan', $idPesanan)->update([
            'stok_dikurangi' => true,
            'stok_dikembalikan' => false,
        ]);
    }

    public function restoreForOrder(int $idPesanan): void
    {
        $pesanan = DB::table('pesanan')->where('id_pesanan', $idPesanan)->lockForUpdate()->first();

        if (! $pesanan || ! $pesanan->stok_dikurangi || $pesanan->stok_dikembalikan) {
            return;
        }

        $detail = DB::table('detail_pemesanan')->where('id_pesanan', $idPesanan)->get();

        foreach ($detail as $item) {
            $this->adjust(
                (int) $item->id_obat,
                (int) $item->jumlah,
                'masuk',
                'pembatalan:'.$idPesanan,
                'Stok dikembalikan karena pesanan dibatalkan.'
            );
        }

        DB::table('pesanan')->where('id_pesanan', $idPesanan)->update(['stok_dikembalikan' => true]);
    }
}
