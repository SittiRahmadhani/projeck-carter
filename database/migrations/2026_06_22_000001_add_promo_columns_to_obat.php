<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('obat', function (Blueprint $table) {
            if (! Schema::hasColumn('obat', 'promo_aktif')) {
                $table->boolean('promo_aktif')->default(false)->after('harga_obat');
            }

            if (! Schema::hasColumn('obat', 'diskon_persen')) {
                $table->unsignedTinyInteger('diskon_persen')->default(0)->after('promo_aktif');
            }
        });
    }

    public function down(): void
    {
        Schema::table('obat', function (Blueprint $table) {
            foreach (['diskon_persen', 'promo_aktif'] as $column) {
                if (Schema::hasColumn('obat', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
