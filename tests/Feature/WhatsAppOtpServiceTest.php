<?php

namespace Tests\Feature;

use App\Services\WhatsAppOtpService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;

class WhatsAppOtpServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_sanitizes_indonesian_phone_numbers(): void
    {
        $service = app(WhatsAppOtpService::class);

        $this->assertSame('6281234567890', $service->sanitizePhoneNumber('0812-3456-7890'));
        $this->assertSame('6281234567890', $service->sanitizePhoneNumber('812 3456 7890'));
        $this->assertSame('6281234567890', $service->sanitizePhoneNumber('+62 812 3456 7890'));
    }

    public function test_it_generates_stores_and_sends_otp_through_fonnte(): void
    {
        config([
            'services.fonnte.token' => 'testing-token',
            'services.fonnte.url' => 'https://api.fonnte.com/send',
        ]);
        Http::fake([
            'https://api.fonnte.com/send' => Http::response(['status' => true], 200),
        ]);

        app(WhatsAppOtpService::class)->generateAndSendOtp('081234567890');

        $otp = DB::table('otps')->where('identifier', '6281234567890')->first();

        $this->assertNotNull($otp);
        $this->assertNull($otp->used_at);
        $this->assertFalse(Hash::check('123456', $otp->token));

        Http::assertSent(function ($request) {
            return $request->hasHeader('Authorization', 'testing-token')
                && $request['target'] === '6281234567890'
                && preg_match('/Kode OTP Apotek Berva: \d{6}/', $request['message']) === 1;
        });
    }

    public function test_it_logs_whatsapp_otp_locally_when_fonnte_token_is_empty(): void
    {
        config([
            'app.env' => 'local',
            'services.fonnte.token' => null,
        ]);
        Http::fake();
        Log::spy();

        app(WhatsAppOtpService::class)->generateAndSendOtp('081234567890');

        $this->assertDatabaseHas('otps', ['identifier' => '6281234567890']);
        $this->assertMatchesRegularExpression('/^\d{6}$/', session('local_wa_otp_debug'));
        Http::assertNothingSent();
        Log::shouldHaveReceived('info')->once();
    }

    public function test_it_verifies_valid_otp_and_marks_it_as_used(): void
    {
        DB::table('otps')->insert([
            'identifier' => '6281234567890',
            'token' => Hash::make('123456'),
            'expires_at' => now()->addMinutes(5),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->assertTrue(app(WhatsAppOtpService::class)->verifyOtp('081234567890', '123456'));

        $otp = DB::table('otps')->where('identifier', '6281234567890')->first();
        $this->assertNotNull($otp->used_at);
    }

    public function test_it_rejects_expired_otp(): void
    {
        DB::table('otps')->insert([
            'identifier' => '6281234567890',
            'token' => Hash::make('123456'),
            'expires_at' => now()->subMinute(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->assertFalse(app(WhatsAppOtpService::class)->verifyOtp('081234567890', '123456'));
    }

    public function test_it_blocks_otp_after_max_failed_attempts(): void
    {
        DB::table('otps')->insert([
            'identifier' => '6281234567890',
            'token' => Hash::make('123456'),
            'expires_at' => now()->addMinutes(5),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $service = app(WhatsAppOtpService::class);

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->assertFalse($service->verifyOtp('081234567890', '000000'));
        }

        $this->assertFalse($service->verifyOtp('081234567890', '123456'));
    }
}
