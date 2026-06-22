<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProductImageController extends Controller
{
    public function show($id)
    {
        $fotoObat = DB::table('obat')
            ->where('id_obat', $id)
            ->value('foto_obat');

        $path = $fotoObat ? 'obat/'.$fotoObat : null;

        abort_unless($path && Storage::disk('public')->exists($path), 404);

        return Storage::disk('public')->response($path);
    }
}
