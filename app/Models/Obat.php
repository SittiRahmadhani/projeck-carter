<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Obat extends Model
{
    protected $table = 'obat';

    protected $primaryKey = 'id_obat';

    public $timestamps = false;

    protected $fillable = [
        'nama_obat',
        'kategori',
        'harga_obat',
        'promo_aktif',
        'diskon_persen',
        'stok',
        'deskripsi',
        'foto_obat',
    ];
}
