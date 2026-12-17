<?php

namespace Tests\Feature;

use App\Models\AccountOtp;
use App\Models\User;
use App\Services\Whatsapp\WhatsAppGateway;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccountActivationTest extends TestCase
{
    use RefreshDatabase;

    private object $gateway;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->seed();

        // Gateway palsu: menangkap pesan WA tanpa mengirim apa pun
        $this->gateway = new class implements WhatsAppGateway {
            public array $messages = [];

            public function send(string $phone, string $message): void
            {
                $this->messages[] = $message;
            }

            public function lastCode(): ?string
            {
                preg_match('/\*(\d{6})\*/', (string) end($this->messages), $m);

                return $m[1] ?? null;
            }
        };

        $this->app->instance(WhatsAppGateway::class, $this->gateway);
    }

    public function test_warga_dapat_mengaktifkan_akun_dengan_otp(): void
    {
        $user = User::where('nik', '3372000000000003')->firstOrFail();

        $this->post('/aktivasi', ['nik' => $user->nik, 'phone' => '081200000003'])
            ->assertRedirect(route('activation.otp'));

        $code = $this->gateway->lastCode();
        $this->assertNotNull($code);

        $this->withSession(['activation_user_id' => $user->id])
            ->post('/aktivasi/verifikasi', ['otp' => $code])
            ->assertRedirect(route('activation.confirm'));

        $otp = AccountOtp::where('user_id', $user->id)->latest('id')->firstOrFail();
        $this->assertNotNull($otp->verified_at);

        $this->withSession(['activation_user_id' => $user->id, 'activation_otp_id' => $otp->id])
            ->post('/aktivasi/konfirmasi', [
                'password'              => 'Rahasia123',
                'password_confirmation' => 'Rahasia123',
            ])
            ->assertRedirect(route('warga.dashboard'));

        $this->assertTrue($user->fresh()->isClaimed());
        $this->assertAuthenticatedAs($user->fresh());
    }

    public function test_nomor_wa_yang_tidak_cocok_ditolak_dan_tidak_mengirim_otp(): void
    {
        $this->post('/aktivasi', ['nik' => '3372000000000003', 'phone' => '081299999999'])
            ->assertSessionHasErrors('nik');

        $this->assertEmpty($this->gateway->messages);
    }

    public function test_akun_yang_sudah_aktif_tidak_bisa_diklaim_ulang(): void
    {
        $this->post('/aktivasi', ['nik' => '3372000000000002', 'phone' => '081200000002'])
            ->assertSessionHasErrors('nik');

        $this->assertEmpty($this->gateway->messages);
    }

    public function test_otp_salah_ditolak(): void
    {
        $user = User::where('nik', '3372000000000003')->firstOrFail();

        $this->post('/aktivasi', ['nik' => $user->nik, 'phone' => '081200000003']);

        $this->withSession(['activation_user_id' => $user->id])
            ->post('/aktivasi/verifikasi', ['otp' => '000000'])
            ->assertSessionHasErrors('otp');
    }

    public function test_akun_belum_diklaim_tidak_bisa_login(): void
    {
        $this->post('/login', ['login' => '3372000000000003', 'password' => 'password'])
            ->assertSessionHasErrors('login');

        $this->assertGuest();
    }

    public function test_login_dengan_nik_dan_email(): void
    {
        $this->post('/login', ['login' => '3372000000000002', 'password' => 'password'])
            ->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();

        $this->post('/logout');

        $this->post('/login', ['login' => 'admin@sira.test', 'password' => 'password'])
            ->assertRedirect(route('dashboard'));
    }

    public function test_pembatasan_akses_berdasarkan_role(): void
    {
        $warga = User::where('nik', '3372000000000002')->firstOrFail();
        $admin = User::where('nik', '3372000000000001')->firstOrFail();

        $this->actingAs($warga)->get('/admin/dashboard')->assertForbidden();
        $this->actingAs($warga)->get('/warga/dashboard')->assertOk();

        $this->actingAs($admin)->get('/admin/dashboard')->assertOk();
        $this->actingAs($admin)->get('/warga/dashboard')->assertForbidden();
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get('/warga/dashboard')->assertRedirect(route('login'));
    }
}