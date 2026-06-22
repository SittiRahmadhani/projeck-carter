<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class FeaturePagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_feature_pages_render(): void
    {
        $adminId = $this->createUser('Admin');
        $session = ['id_user' => $adminId, 'nama' => 'Admin Test', 'role' => 'Admin'];

        $this->withSession($session)->get('/admin')
            ->assertOk()
            ->assertDontSee('1        <div', false);
        $this->withSession($session)->get('/pesanan')->assertOk();
        $this->withSession($session)->get('/stok')->assertOk();
        $this->withSession($session)->get('/stok/cetak/laporan')->assertOk();
    }

    public function test_checkout_uses_saved_address_and_coordinates(): void
    {
        $userId = $this->createUser('Pasien', [
            'alamat' => 'Jl. Tersimpan No. 1',
            'no_hp' => '08123456789',
            'latitude' => -6.2,
            'longitude' => 106.8,
        ]);
        $obatId = DB::table('obat')->insertGetId([
            'nama_obat' => 'Obat Test',
            'harga_obat' => 5000,
            'stok' => 10,
            'stok_minimum' => 2,
        ]);

        $this->withSession([
            'id_user' => $userId,
            'nama' => 'User Test',
            'role' => 'Pasien',
            'cart' => [$obatId => ['nama' => 'Obat Test', 'jumlah' => 1, 'harga' => 5000]],
        ])->get('/checkout')
            ->assertOk()
            ->assertSee('Jl. Tersimpan No. 1')
            ->assertSee('08123456789');
    }

    public function test_registration_creates_session_without_otp(): void
    {
        $this->post('/proses-daftar', [
            'nama' => 'Pasien Baru',
            'email' => 'baru@example.test',
            'password' => 'password',
        ])->assertRedirect('/')
            ->assertSessionHas('nama', 'Pasien Baru')
            ->assertSessionHas('role', 'Pasien');

        $userId = DB::table('user')->where('email', 'baru@example.test')->value('id');

        $this->assertNotNull($userId);
        $this->assertSame($userId, session('id_user'));
        $this->assertDatabaseMissing('otp_verifications', ['tujuan' => 'baru@example.test', 'purpose' => 'register']);
    }

    public function test_verified_patient_login_creates_session_without_otp(): void
    {
        $userId = $this->createUser('Pasien', ['email' => 'pasien-login@example.test']);

        $this->post('/proses-login', [
            'username' => 'pasien-login@example.test',
            'password' => 'password',
        ])->assertRedirect('/')
            ->assertSessionHas('id_user', $userId)
            ->assertSessionHas('role', 'Pasien');

        $this->assertDatabaseMissing('otp_verifications', [
            'user_id' => $userId,
            'purpose' => 'login',
        ]);
    }

    public function test_unverified_patient_login_creates_session_without_otp(): void
    {
        $userId = $this->createUser('Pasien', [
            'email' => 'pasien-unverified@example.test',
            'email_verified_at' => null,
        ]);

        $this->post('/proses-login', [
            'username' => 'pasien-unverified@example.test',
            'password' => 'password',
        ])->assertRedirect('/')
            ->assertSessionHas('id_user', $userId)
            ->assertSessionHas('role', 'Pasien');

        $this->assertDatabaseMissing('otp_verifications', [
            'user_id' => $userId,
            'purpose' => 'login',
        ]);
    }

    public function test_admin_login_redirects_to_dashboard_without_otp(): void
    {
        $userId = $this->createUser('Admin', ['email' => 'admin-login@example.test']);

        $this->post('/proses-login', [
            'username' => 'admin-login@example.test',
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('id_user', $userId)
            ->assertSessionHas('role', 'Admin');

        $this->assertDatabaseMissing('otp_verifications', [
            'user_id' => $userId,
            'purpose' => 'login',
        ]);
    }

    public function test_success_message_does_not_open_login_modal_for_logged_in_user(): void
    {
        $userId = $this->createUser('Pasien');

        $this->withSession([
            'id_user' => $userId,
            'nama' => 'Pasien Test',
            'role' => 'Pasien',
            'status_sukses' => 'Berhasil masuk sistem.',
        ])->get('/')
            ->assertOk()
            ->assertSee("window.location.hash === '#modal-auth' || false", false)
            ->assertDontSee('Berhasil masuk sistem.');
    }

    public function test_profile_can_be_updated(): void
    {
        $userId = $this->createUser('Pasien', ['email' => 'profil-lama@example.test']);

        $this->withSession([
            'id_user' => $userId,
            'nama' => 'Pasien Test',
            'role' => 'Pasien',
        ])->post(route('profil.update'), [
            'nama' => 'Nama Baru',
            'email' => 'profil-baru@example.test',
            'alamat' => 'Jl. Baru No. 2',
            'no_hp' => '081234567890',
            'latitude' => -6.21,
            'longitude' => 106.82,
        ])->assertRedirect(route('profil.show'))
            ->assertSessionHas('nama', 'Nama Baru');

        $this->assertDatabaseHas('user', [
            'id' => $userId,
            'nama' => 'Nama Baru',
            'email' => 'profil-baru@example.test',
            'alamat' => 'Jl. Baru No. 2',
            'no_hp' => '081234567890',
        ]);
    }

    public function test_profile_page_shows_recent_orders_from_controller(): void
    {
        $userId = $this->createUser('Pasien');
        DB::table('pesanan')->insert([
            'id_user' => $userId,
            'nama_pelanggan' => 'Pasien Test',
            'tanggal_pesanan' => now()->toDateString(),
            'status' => 'menunggu',
            'total_harga' => 25000,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->withSession([
            'id_user' => $userId,
            'nama' => 'Pasien Test',
            'role' => 'Pasien',
        ])->get(route('profil.show'))
            ->assertOk()
            ->assertSee('Pesanan #');
    }

    public function test_admin_can_store_and_update_product(): void
    {
        $adminId = $this->createUser('Admin');
        $adminSession = ['id_user' => $adminId, 'nama' => 'Admin Test', 'role' => 'Admin'];

        $this->withSession($adminSession)->post(route('admin.produk.simpan'), [
            'nama_obat' => 'Obat Admin Test',
            'kategori' => 'obat umum',
            'harga' => 12000,
            'promo_aktif' => '1',
            'diskon_persen' => 10,
            'stok' => 20,
            'deskripsi' => 'Deskripsi test',
        ])->assertRedirect('/produk');

        $obatId = DB::table('obat')->where('nama_obat', 'Obat Admin Test')->value('id_obat');
        $this->assertNotNull($obatId);

        $this->withSession($adminSession)->put(route('admin.produk.update', $obatId), [
            'nama_obat' => 'Obat Admin Update',
            'kategori' => 'vitamin',
            'harga' => 15000,
            'diskon_persen' => 0,
            'stok' => 25,
            'deskripsi' => 'Deskripsi update',
        ])->assertRedirect('/produk');

        $this->assertDatabaseHas('obat', [
            'id_obat' => $obatId,
            'nama_obat' => 'Obat Admin Update',
            'kategori' => 'vitamin',
            'harga_obat' => 15000,
            'promo_aktif' => false,
            'diskon_persen' => 0,
            'stok' => 25,
        ]);
    }

    private function createUser(string $role, array $overrides = []): int
    {
        return DB::table('user')->insertGetId(array_merge([
            'nama' => $role.' Test',
            'email' => uniqid().'@example.test',
            'password' => bcrypt('password'),
            'alamat' => '-',
            'role' => $role,
            'email_verified_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ], $overrides));
    }
}
