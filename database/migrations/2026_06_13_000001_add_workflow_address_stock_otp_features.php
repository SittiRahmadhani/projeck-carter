<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('user', function (Blueprint $table) {
            $table->string('no_hp', 30)->nullable()->after('alamat');
            $table->decimal('latitude', 10, 8)->nullable()->after('no_hp');
            $table->decimal('longitude', 11, 8)->nullable()->after('latitude');
            $table->timestamp('email_verified_at')->nullable()->after('longitude');
        });

        DB::table('user')->whereNull('email_verified_at')->update(['email_verified_at' => now()]);

        Schema::table('obat', function (Blueprint $table) {
            $table->unsignedInteger('stok_minimum')->default(10)->after('stok');
        });

        Schema::table('pesanan', function (Blueprint $table) {
            $table->text('alasan_penolakan')->nullable()->after('status');
            $table->decimal('latitude_pengantaran', 10, 8)->nullable()->after('alamat');
            $table->decimal('longitude_pengantaran', 11, 8)->nullable()->after('latitude_pengantaran');
            $table->unsignedBigInteger('divalidasi_oleh')->nullable()->after('catatan');
            $table->timestamp('divalidasi_pada')->nullable()->after('divalidasi_oleh');
            $table->boolean('stok_dikurangi')->default(false)->after('divalidasi_pada');
            $table->boolean('stok_dikembalikan')->default(false)->after('stok_dikurangi');
        });

        Schema::create('riwayat_status_pesanan', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_pesanan')->index();
            $table->string('status_lama')->nullable();
            $table->string('status_baru');
            $table->text('catatan')->nullable();
            $table->unsignedBigInteger('diubah_oleh')->nullable();
            $table->timestamps();
        });

        Schema::create('stok_mutasi', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_obat')->index();
            $table->string('jenis');
            $table->integer('jumlah');
            $table->integer('stok_sebelum');
            $table->integer('stok_sesudah');
            $table->string('referensi')->nullable();
            $table->text('catatan')->nullable();
            $table->unsignedBigInteger('dibuat_oleh')->nullable();
            $table->timestamps();
        });

        Schema::create('otp_verifications', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->string('tujuan')->index();
            $table->string('channel')->default('email');
            $table->string('purpose');
            $table->string('otp_hash');
            $table->timestamp('expires_at');
            $table->timestamp('verified_at')->nullable();
            $table->unsignedTinyInteger('attempts')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('otp_verifications');
        Schema::dropIfExists('stok_mutasi');
        Schema::dropIfExists('riwayat_status_pesanan');

        Schema::table('pesanan', function (Blueprint $table) {
            $table->dropColumn([
                'alasan_penolakan',
                'latitude_pengantaran',
                'longitude_pengantaran',
                'divalidasi_oleh',
                'divalidasi_pada',
                'stok_dikurangi',
                'stok_dikembalikan',
            ]);
        });

        Schema::table('obat', function (Blueprint $table) {
            $table->dropColumn('stok_minimum');
        });

        Schema::table('user', function (Blueprint $table) {
            $table->dropColumn(['no_hp', 'latitude', 'longitude', 'email_verified_at']);
        });
    }
};
