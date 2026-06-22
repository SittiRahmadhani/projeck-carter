<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('obat', function (Blueprint $table) {
            if (!Schema::hasColumn('obat', 'kategori')) {
                $table->string('kategori')->default('obat umum')->after('stok');
            }

            if (!Schema::hasColumn('obat', 'foto_obat')) {
                $table->string('foto_obat')->nullable()->after('deskripsi');
            }
        });

        Schema::table('pesanan', function (Blueprint $table) {
            if (!Schema::hasColumn('pesanan', 'nama_pelanggan')) {
                $table->string('nama_pelanggan')->nullable()->after('id_user');
            }

            if (!Schema::hasColumn('pesanan', 'no_hp')) {
                $table->string('no_hp')->nullable()->after('nama_pelanggan');
            }

            if (!Schema::hasColumn('pesanan', 'alamat')) {
                $table->text('alamat')->nullable()->after('no_hp');
            }

            if (!Schema::hasColumn('pesanan', 'total_harga')) {
                $table->decimal('total_harga', 10, 2)->default(0)->after('status');
            }

            if (!Schema::hasColumn('pesanan', 'foto_resep')) {
                $table->string('foto_resep')->nullable()->after('total_harga');
            }

            if (!Schema::hasColumn('pesanan', 'catatan')) {
                $table->text('catatan')->nullable()->after('foto_resep');
            }

            if (!Schema::hasColumn('pesanan', 'created_at')) {
                $table->timestamps();
            }
        });

        Schema::table('pembayaran', function (Blueprint $table) {
            if (!Schema::hasColumn('pembayaran', 'bukti_bayar')) {
                $table->string('bukti_bayar')->nullable()->after('status_bayar');
            }

            if (!Schema::hasColumn('pembayaran', 'created_at')) {
                $table->timestamps();
            }
        });

        Schema::table('user', function (Blueprint $table) {
            if (!Schema::hasColumn('user', 'role')) {
                $table->string('role')->default('Pasien')->after('password');
            }

            if (!Schema::hasColumn('user', 'created_at')) {
                $table->timestamps();
            }
        });
    }

    public function down(): void
    {
        Schema::table('pembayaran', function (Blueprint $table) {
            foreach (['bukti_bayar', 'created_at', 'updated_at'] as $column) {
                if (Schema::hasColumn('pembayaran', $column)) {
                    $table->dropColumn($column);
                }
            }
        });

        Schema::table('pesanan', function (Blueprint $table) {
            foreach (['nama_pelanggan', 'no_hp', 'alamat', 'total_harga', 'foto_resep', 'catatan', 'created_at', 'updated_at'] as $column) {
                if (Schema::hasColumn('pesanan', $column)) {
                    $table->dropColumn($column);
                }
            }
        });

        Schema::table('obat', function (Blueprint $table) {
            foreach (['kategori', 'foto_obat'] as $column) {
                if (Schema::hasColumn('obat', $column)) {
                    $table->dropColumn($column);
                }
            }
        });

        Schema::table('user', function (Blueprint $table) {
            foreach (['role', 'created_at', 'updated_at'] as $column) {
                if (Schema::hasColumn('user', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
