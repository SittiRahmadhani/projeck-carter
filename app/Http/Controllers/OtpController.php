<?php

namespace App\Http\Controllers;

use App\Services\OtpService;
use App\Services\WhatsAppOtpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use RuntimeException;

class OtpController extends Controller
{
    public function show()
    {
        abort_unless(session()->has('pending_user_id'), 404);

        $channel = session('pending_otp_channel', 'email');

        return view('auth.otp', compact('channel'));
    }

    public function verify(Request $request, OtpService $otpService, WhatsAppOtpService $whatsAppOtpService)
    {
        $request->validate(['otp' => 'required|digits:6']);
        $userId = (int) session('pending_user_id');
        $user = DB::table('user')->where('id', $userId)->first();
        abort_unless($user, 404);

        $isValid = session('pending_otp_channel') === 'wa'
            ? $whatsAppOtpService->verifyOtp((string) ($user->no_hp ?? ''), $request->otp)
            : $otpService->verify($userId, $request->otp);

        if (! $isValid) {
            return back()->withErrors(['otp' => 'OTP salah, kedaluwarsa, atau terlalu banyak percobaan.']);
        }

        DB::table('user')->where('id', $userId)->update(['email_verified_at' => now(), 'updated_at' => now()]);
        session()->forget(['pending_user_id', 'pending_otp_purpose', 'pending_otp_channel', 'local_wa_otp_debug']);
        session(['id_user' => $user->id, 'nama' => $user->nama, 'role' => $user->role ?? 'Pasien']);

        return strtolower($user->role ?? '') === 'admin'
            ? redirect()->route('admin.dashboard')
            : redirect('/')->with('status_sukses', 'Email berhasil diverifikasi.');
    }

    public function resend(OtpService $otpService, WhatsAppOtpService $whatsAppOtpService)
    {
        $user = DB::table('user')->where('id', session('pending_user_id'))->first();
        abort_unless($user, 404);

        try {
            if (session('pending_otp_channel') === 'wa') {
                $whatsAppOtpService->generateAndSendOtp((string) ($user->no_hp ?? ''));
            } else {
                $otpService->send($user, session('pending_otp_purpose', 'login'), session('pending_otp_channel', 'email'));
            }
        } catch (InvalidArgumentException|RuntimeException $exception) {
            return back()->withErrors(['otp' => $exception->getMessage()]);
        }

        return back()->with('sukses', 'OTP baru telah dikirim.');
    }
}
