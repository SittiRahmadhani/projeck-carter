<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    /**
     * PROSES AUTENTIKASI LOGIN
     * - Login pakai email + password
     * - Cocokkan password memakai Hash::check
     * - Simpan id_user, nama, role ke session
     */
    public function loginProses(Request $request)
    {
        // Validasi input login dari modal home.
        $request->validate([
            'username' => 'required|email|max:255',
            'password' => 'required',
        ]);

        // Ambil data user berdasarkan email.
        $user = DB::table('user')
            ->where('email', $request->username)
            ->first();

        // Cek apakah user ditemukan dan password cocok
        if ($user && Hash::check($request->password, $user->password)) {
            session([
                'id_user' => $user->id,
                'nama' => $user->nama,
                'role' => $user->role ?? 'Pasien',
            ]);

            return strtolower($user->role ?? '') === 'admin'
                ? redirect()->route('admin.dashboard')
                : redirect('/')->with('status_sukses', 'Berhasil masuk sistem.');
        }

        // Jika gagal, kembalikan ke modal auth dengan error validasi 'loginError'
        return redirect('/#modal-auth')
            ->withErrors(['loginError' => 'Email atau Kata Sandi salah!'])
            ->withInput();
    }

    /**
     * PROSES PENDAFTARAN AKUN BARU (REGISTER)
     * - Input: nama, email, password
     * - Password di-bcrypt() sebelum disimpan
     * - role default: Pasien
     * - Wajib cek email sudah terdaftar atau belum
     * - Redirect ke /#modal-auth dengan session sukses
     */
    public function registerProses(Request $request)
    {
        // Validasi input register (sesuai requirement: nama, email, password)
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:user,email',
            'no_hp' => 'nullable|string|max:30',
            'password' => 'required|min:6',
        ]);

        // Insert data user baru
        $userId = DB::table('user')->insertGetId([
            'nama' => $request->nama,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'alamat' => '-',
            'no_hp' => $request->no_hp,
            'role' => 'Pasien',
            'email_verified_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        session([
            'id_user' => $userId,
            'nama' => $request->nama,
            'role' => 'Pasien',
        ]);

        return redirect('/')->with('status_sukses', 'Akun berhasil dibuat.');
    }

    /**
     * PROSES LOGOUT
     */
    public function logout(Request $request)
    {
        $cart = $request->session()->get('cart');

        $request->session()->forget([
            'id_user',
            'nama',
            'role'
        ]);
        $request->session()->regenerateToken();

        if ($cart !== null) {
            $request->session()->put('cart', $cart);
        }

        return redirect('/')
            ->with('status_sukses', 'Berhasil keluar sistem.');
    }
}
