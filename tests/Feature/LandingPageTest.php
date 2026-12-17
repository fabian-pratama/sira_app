<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingPageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed();
    }

    public function test_tamu_melihat_landing_dengan_tombol_masuk_dan_aktivasi(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Sistem Informasi & Pelaporan RT/RW', false)
            ->assertSee('Aktivasi Akun Warga')
            ->assertSee(route('login'), false)
            ->assertDontSee('Buka Dashboard');
    }

    public function test_landing_memuat_seluruh_seksi_utama(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('id="solusi"', false)
            ->assertSee('id="fitur"', false)
            ->assertSee('id="alur"', false)
            ->assertSee('id="peran"', false)
            ->assertSee('id="keamanan"', false)
            ->assertSee('id="roadmap"', false);
    }

    public function test_admin_yang_login_melihat_tombol_dashboard(): void
    {
        $admin = User::where('email', 'admin@sira.test')->firstOrFail();

        $this->actingAs($admin)
            ->get('/')
            ->assertOk()
            ->assertSee('Buka Dashboard');
    }

    public function test_warga_aktif_melihat_tombol_dashboard(): void
    {
        $siti = User::where('email', 'siti@sira.test')->firstOrFail();

        $this->actingAs($siti)
            ->get('/')
            ->assertOk()
            ->assertSee('Buka Dashboard');
    }
}