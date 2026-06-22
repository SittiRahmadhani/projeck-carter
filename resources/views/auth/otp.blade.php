<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi OTP - Apotek Berva</title>
    <style>
        *{box-sizing:border-box;font-family:Arial,sans-serif}body{margin:0;background:#f8fafc;color:#334155;display:grid;place-items:center;min-height:100vh;padding:16px}
        .card{background:white;width:min(420px,100%);padding:28px;border:1px solid #e2e8f0;border-radius:12px;box-shadow:0 10px 30px rgba(0,0,0,.06)}
        input{width:100%;padding:14px;border:1px solid #cbd5e1;border-radius:7px;font-size:1.2rem;letter-spacing:.35rem;text-align:center;margin:12px 0}
        button{width:100%;padding:12px;border:0;border-radius:7px;background:#009688;color:white;font-weight:700;cursor:pointer}.secondary{background:#e0f2f1;color:#00796b;margin-top:10px}
        .error{background:#fee2e2;color:#b91c1c;padding:10px;border-radius:6px;margin-bottom:10px}.success{background:#dcfce7;color:#166534;padding:10px;border-radius:6px;margin-bottom:10px}
    </style>
</head>
<body><main class="card">
    <h2 style="margin-top:0">Verifikasi OTP</h2>
    <p>Kode enam digit telah dikirim lewat {{ $channel === 'wa' ? 'WhatsApp' : 'email' }} dan berlaku selama 5 menit.</p>
    @if(app()->environment(['local', 'testing']) && session('local_wa_otp_debug'))
        <div class="success">Kode OTP lokal: <strong>{{ session('local_wa_otp_debug') }}</strong></div>
    @endif
    @if($errors->any())<div class="error">{{ $errors->first() }}</div>@endif
    @if(session('sukses'))<div class="success">{{ session('sukses') }}</div>@endif
    <form action="{{ route('otp.verify') }}" method="POST">@csrf<input name="otp" inputmode="numeric" maxlength="6" required autofocus><button>Verifikasi</button></form>
    <form action="{{ route('otp.resend') }}" method="POST">@csrf<button class="secondary">Kirim Ulang OTP</button></form>
</main></body></html>
