<?php

namespace Tests\Feature;

use App\Services\OrderWorkflowService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class OrderWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_approval_decreases_stock_once_and_records_history(): void
    {
        $userId = $this->createUser();
        $obatId = DB::table('obat')->insertGetId([
            'nama_obat' => 'Obat Test',
            'harga_obat' => 10000,
            'stok' => 10,
            'stok_minimum' => 2,
        ]);
        $pesananId = DB::table('pesanan')->insertGetId([
            'id_user' => $userId,
            'tanggal_pesanan' => now()->toDateString(),
            'status' => 'menunggu validasi',
        ]);
        DB::table('detail_pemesanan')->insert([
            'id_pesanan' => $pesananId,
            'id_obat' => $obatId,
            'jumlah' => 3,
            'subtotal' => 30000,
        ]);

        $this->withSession(['id_user' => $userId]);
        app(OrderWorkflowService::class)->transition($pesananId, 'disetujui', 'Valid');

        $this->assertDatabaseHas('obat', ['id_obat' => $obatId, 'stok' => 7]);
        $this->assertDatabaseHas('pesanan', ['id_pesanan' => $pesananId, 'status' => 'disetujui', 'stok_dikurangi' => true]);
        $this->assertDatabaseHas('riwayat_status_pesanan', ['id_pesanan' => $pesananId, 'status_baru' => 'disetujui']);
        $this->assertDatabaseHas('stok_mutasi', ['id_obat' => $obatId, 'stok_sebelum' => 10, 'stok_sesudah' => 7]);
    }

    public function test_rejection_records_reason_without_decreasing_stock(): void
    {
        $userId = $this->createUser();
        $pesananId = DB::table('pesanan')->insertGetId([
            'id_user' => $userId,
            'tanggal_pesanan' => now()->toDateString(),
            'status' => 'menunggu validasi',
        ]);

        app(OrderWorkflowService::class)->transition($pesananId, 'ditolak', 'Resep tidak terbaca.');

        $this->assertDatabaseHas('pesanan', [
            'id_pesanan' => $pesananId,
            'status' => 'ditolak',
            'alasan_penolakan' => 'Resep tidak terbaca.',
            'stok_dikurangi' => false,
        ]);
    }

    private function createUser(): int
    {
        return DB::table('user')->insertGetId([
            'nama' => 'User Test',
            'email' => uniqid().'@example.test',
            'password' => bcrypt('password'),
            'alamat' => '-',
            'role' => 'Pasien',
            'email_verified_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
