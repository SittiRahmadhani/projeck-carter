<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function show()
    {
        $user = $this->currentUser();

        if (! $user) {
            return redirect('/#modal-auth')->withErrors(['loginError' => 'Silakan login terlebih dahulu.']);
        }

        $pesananSaya = DB::table('pesanan')
            ->where('id_user', $user->id)
            ->orderBy('tanggal_pesanan', 'desc')
            ->limit(5)
            ->get();

        return view('pembeli.profil', compact('user', 'pesananSaya'));
    }

    public function update(Request $request)
    {
        $user = $this->currentUser();

        if (! $user) {
            return redirect('/#modal-auth')->withErrors(['loginError' => 'Silakan login terlebih dahulu.']);
        }

        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'alamat' => 'required|string|max:500',
            'no_hp' => 'nullable|string|max:30',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'password' => 'nullable|string|min:6',
        ]);

        $emailDipakai = DB::table('user')
            ->where('email', $request->email)
            ->where('id', '!=', $user->id)
            ->exists();

        if ($emailDipakai) {
            return redirect()->route('profil.show')
                ->withErrors(['email' => 'Email sudah digunakan akun lain.'])
                ->withInput();
        }

        $data = [
            'nama' => $request->nama,
            'email' => $request->email,
            'alamat' => $request->alamat,
            'no_hp' => $request->no_hp,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'updated_at' => now(),
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        DB::table('user')->where('id', $user->id)->update($data);

        session([
            'nama' => $request->nama,
        ]);

        return redirect()->route('profil.show')->with('sukses', 'Profil berhasil diperbarui.');
    }

    private function currentUser(): ?object
    {
        if (! session()->has('id_user')) {
            return null;
        }

        return DB::table('user')->where('id', session('id_user'))->first();
    }
}
