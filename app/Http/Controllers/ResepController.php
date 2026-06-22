<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ResepController extends Controller
{
    public function store(Request $request)
    {
        $userId = session('id_user');

        $request->validate([
            'id_pesanan' => 'nullable|integer',
            'foto_resep' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'catatan' => 'nullable|string|max:1000',
        ]);

        $query = DB::table('pesanan')
            ->where('id_user', $userId)
            ->whereNotIn('status', ['selesai', 'ditolak', 'dibatalkan']);

        if ($request->filled('id_pesanan')) {
            $query->where('id_pesanan', (int) $request->input('id_pesanan'));
        } else {
            $query->orderByDesc('tanggal_pesanan')->orderByDesc('id_pesanan');
        }

        // Pastikan resep hanya ditempel ke pesanan aktif milik user login.
        $pesanan = $query->first();

        if (! $pesanan) {
            return redirect()->back()->with('resep_error', 'Pesanan aktif tidak ditemukan. Buat pesanan terlebih dahulu sebelum mengunggah resep.');
        }

        $idPesanan = (int) $pesanan->id_pesanan;

        if (in_array($pesanan->status, ['selesai', 'ditolak', 'dibatalkan'], true)) {
            return redirect()->back()->with('resep_error', 'Resep tidak dapat diunggah untuk pesanan yang sudah selesai, ditolak, atau dibatalkan.');
        }

        $path = $request->file('foto_resep')->store('foto_resep', 'public');

        $statusLama = $pesanan->status ?? null;
        $statusBaru = 'menunggu validasi';

        DB::table('pesanan')->where('id_pesanan', $idPesanan)->update([
            'foto_resep' => $path,
            'catatan' => $request->catatan,
            'status' => $statusBaru,
            'updated_at' => now(),
        ]);

        DB::table('riwayat_status_pesanan')->insert([
            'id_pesanan' => $idPesanan,
            'status_lama' => $statusLama,
            'status_baru' => $statusBaru,
            'catatan' => 'Resep diunggah oleh pelanggan.',
            'diubah_oleh' => $userId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        if (! empty($pesanan->foto_resep) && Storage::disk('public')->exists($pesanan->foto_resep)) {
            Storage::disk('public')->delete($pesanan->foto_resep);
        }

        return redirect()->back()->with('resep_success', 'Resep berhasil diunggah! Mohon tunggu konfirmasi dari admin.');
    }
}
