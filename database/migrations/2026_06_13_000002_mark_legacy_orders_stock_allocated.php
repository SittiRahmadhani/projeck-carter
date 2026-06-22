<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('pesanan')
            ->whereNotIn('status', ['menunggu validasi', 'ditolak'])
            ->update(['stok_dikurangi' => true]);
    }

    public function down(): void
    {
        DB::table('pesanan')->update(['stok_dikurangi' => false]);
    }
};
