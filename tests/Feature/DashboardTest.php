<?php

namespace Tests\Feature;

use App\Enums\ComplaintStatus;
use App\Enums\DueStatus;
use App\Enums\LetterStatus;
use App\Enums\LetterType;
use App\Models\Complaint;
use App\Models\Due;
use App\Models\LetterRequest;
use App\Models\User;
use App\Services\DashboardStatsService;
use App\Support\Period;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $siti;
    private User $agus;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->seed();

        $this->admin = User::where('nik', '3372000000000001')->firstOrFail();
        $this->siti  = User::where('nik', '3372000000000002')->firstOrFail();
        $this->agus  = User::where('nik', '3372000000000003')->firstOrFail();
    }

    private function complaint(User $user, ComplaintStatus $status): Complaint
    {
        return Complaint::create([
            'user_id'     => $user->id,
            'title'       => 'Laporan uji',
            'description' => 'Deskripsi laporan untuk pengujian.',
            'status'      => $status,
        ]);
    }

    public function test_statistik_admin_dihitung_dengan_benar(): void
    {
        $period = Period::current();

        LetterRequest::create([
            'user_id' => $this->siti->id, 'letter_type' => LetterType::Ktp,
            'purpose' => 'Perpanjangan KTP', 'status' => LetterStatus::Pending,
        ]);
        $this->complaint($this->siti, ComplaintStatus::Pending);
        $this->complaint($this->agus, ComplaintStatus::Resolved);

        Due::create(['user_id' => $this->siti->id, 'month_year' => $period, 'amount' => 50000,
            'status' => DueStatus::Paid, 'payment_date' => now()->toDateString()]);
        Due::create(['user_id' => $this->agus->id, 'month_year' => $period, 'amount' => 50000,
            'status' => DueStatus::Unpaid]);

        $stats = app(DashboardStatsService::class)->forAdmin();

        $this->assertSame(3, $stats['residents']['total']);
        $this->assertSame(1, $stats['residents']['active']);
        $this->assertSame(2, $stats['residents']['unclaimed']);
        $this->assertSame(1, $stats['letters_pending']);
        $this->assertSame(1, $stats['complaints_open']);
        $this->assertSame(50000, $stats['income_total']);
        $this->assertSame(50000, $stats['outstanding_total']);
        $this->assertSame(2, $stats['dues']['total']);
        $this->assertSame(1, $stats['dues']['paid']);
        $this->assertSame(50, $stats['dues']['rate']);
        $this->assertCount(6, $stats['trend']);
        $this->assertSame(100000, $stats['trend']->last()['billed']);
        $this->assertSame(50000, $stats['trend']->last()['collected']);
    }

    public function test_statistik_warga_hanya_menghitung_data_miliknya(): void
    {
        $period = Period::current();

        Due::create(['user_id' => $this->siti->id, 'month_year' => $period, 'amount' => 50000, 'status' => DueStatus::Unpaid]);
        Due::create(['user_id' => $this->agus->id, 'month_year' => $period, 'amount' => 99000, 'status' => DueStatus::Unpaid]);
        $this->complaint($this->siti, ComplaintStatus::Process);
        $this->complaint($this->agus, ComplaintStatus::Pending);

        $stats = app(DashboardStatsService::class)->forWarga($this->siti);

        $this->assertSame(50000, $stats['unpaid_total']);
        $this->assertSame(1, $stats['unpaid_count']);
        $this->assertSame(1, $stats['complaints_open']);
        $this->assertNotNull($stats['current_due']);
        $this->assertSame($this->siti->id, $stats['current_due']->user_id);
    }

    public function test_dashboard_admin_tampil(): void
    {
        $this->actingAs($this->admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard Pengurus RT')
            ->assertSee('Total Warga');
    }

    public function test_dashboard_warga_menampilkan_status_iuran(): void
    {
        $this->actingAs($this->siti)->get(route('warga.dashboard'))
            ->assertOk()
            ->assertSee('Belum ada tagihan');

        Due::create([
            'user_id' => $this->siti->id, 'month_year' => Period::current(),
            'amount' => 50000, 'status' => DueStatus::Unpaid,
        ]);

        $this->actingAs($this->siti)->get(route('warga.dashboard'))
            ->assertOk()
            ->assertSee('Belum Lunas')
            ->assertSee('Rp 50.000');
    }

    public function test_dashboard_tidak_bisa_dibuka_lintas_role(): void
    {
        $this->actingAs($this->siti)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($this->admin)->get(route('warga.dashboard'))->assertForbidden();
    }
}