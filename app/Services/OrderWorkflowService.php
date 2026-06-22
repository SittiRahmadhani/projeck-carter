<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class OrderWorkflowService
{
    public const STATUSES = [
        'menunggu validasi',
        'disetujui',
        'menunggu pembayaran',
        'menunggu verifikasi pembayaran',
        'menunggu konfirmasi whatsapp',
        'diproses',
        'dikirim',
        'selesai',
        'ditolak',
        'dibatalkan',
    ];

    private const TRANSITIONS = [
        'menunggu validasi' => ['disetujui', 'ditolak'],
        'disetujui' => ['menunggu pembayaran', 'menunggu verifikasi pembayaran', 'menunggu konfirmasi whatsapp', 'diproses', 'dibatalkan'],
        'menunggu pembayaran' => ['menunggu verifikasi pembayaran', 'menunggu konfirmasi whatsapp', 'diproses', 'dibatalkan'],
        'menunggu verifikasi pembayaran' => ['diproses', 'dibatalkan'],
        'menunggu konfirmasi whatsapp' => ['diproses', 'dibatalkan'],
        'diproses' => ['dikirim', 'dibatalkan'],
        'dikirim' => ['selesai'],
        'selesai' => [],
        'ditolak' => [],
        'dibatalkan' => [],
    ];

    public function __construct(private StockService $stockService) {}

    public function transition(int $idPesanan, string $statusBaru, ?string $catatan = null): void
    {
        $statusBaru = strtolower(trim($statusBaru));

        if (! in_array($statusBaru, self::STATUSES, true)) {
            throw new InvalidArgumentException('Status pesanan tidak valid.');
        }

        DB::transaction(function () use ($idPesanan, $statusBaru, $catatan) {
            $pesanan = DB::table('pesanan')->where('id_pesanan', $idPesanan)->lockForUpdate()->first();

            if (! $pesanan) {
                throw new InvalidArgumentException('Pesanan tidak ditemukan.');
            }

            $statusLama = strtolower($pesanan->status);

            if ($statusLama === $statusBaru) {
                return;
            }

            $allowed = self::TRANSITIONS[$statusLama] ?? self::STATUSES;

            if (! in_array($statusBaru, $allowed, true)) {
                throw new InvalidArgumentException("Status tidak dapat diubah dari {$statusLama} menjadi {$statusBaru}.");
            }

            if ($statusBaru === 'disetujui') {
                $this->stockService->decreaseForOrder($idPesanan);
            }

            if ($statusBaru === 'dibatalkan') {
                $this->stockService->restoreForOrder($idPesanan);
            }

            $data = [
                'status' => $statusBaru,
                'updated_at' => now(),
            ];

            if ($statusBaru === 'ditolak') {
                $data['alasan_penolakan'] = $catatan;
            }

            if (in_array($statusBaru, ['disetujui', 'ditolak'], true)) {
                $data['divalidasi_oleh'] = session('id_user');
                $data['divalidasi_pada'] = now();
            }

            DB::table('pesanan')->where('id_pesanan', $idPesanan)->update($data);

            if (DB::table('pembayaran')->where('id_pesanan', $idPesanan)->exists()) {
                $statusBayar = match ($statusBaru) {
                    'diproses', 'dikirim', 'selesai' => 'terverifikasi',
                    'dibatalkan', 'ditolak' => $statusBaru,
                    default => null,
                };

                if ($statusBayar) {
                    DB::table('pembayaran')->where('id_pesanan', $idPesanan)->update([
                        'status_bayar' => $statusBayar,
                        'updated_at' => now(),
                    ]);
                }
            }

            DB::table('riwayat_status_pesanan')->insert([
                'id_pesanan' => $idPesanan,
                'status_lama' => $statusLama,
                'status_baru' => $statusBaru,
                'catatan' => $catatan,
                'diubah_oleh' => session('id_user'),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });
    }
}
