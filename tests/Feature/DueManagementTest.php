<?php

namespace Tests\Feature;

use App\Enums\DueStatus;
use App\Models\Due;
use App\Models\User;
use App\Support\Period;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DueManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $siti;
    private User $agus;
    private User $dewi;
    private string $period;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->seed();

        $this->admin  = User::where('nik', '3372000000000001')->firstOrFail();
        $this->siti   = User::where('nik', '3372000000000002')->firstOrFail();
        $this->agus   = User::where('nik', '3372000000000003')->firstOrFail();
        $this->dewi   = User::where('nik', '3372000000000004')->firstOrFail();
        $this->period = Period::current();
    }

    private function makeDue(User $user, array $overrides = []): Due
    {
        return Due::create(array_merge([
            'user_id'    => $user->id,
            'month_year' => $this->period,
            'amount'     => 50000,
            'status'     => DueStatus::Unpaid,
        ], $overrides));
    }

    // ───────── Tagihan massal ─────────

    public function test_generate_membuat_tagihan_untuk_semua_warga_dan_aman_diulang(): void
    {
        $payload = ['month_year' => $this->period, 'amount' => '50.000'];

        $this->actingAs($this->admin)->post(route('admin.dues.generate'), $payload)
            ->assertRedirect(route('admin.dues.index', ['period' => $this->period]))
            ->assertSessionHas('status');

        $this->assertSame(3, Due::where('month_year', $this->period)->count());
        $this->assertSame(50000, Due::first()->amount);

        $this->actingAs($this->admin)->post(route('admin.dues.generate'), $payload);
        $this->assertSame(3, Due::where('month_year', $this->period)->count());
    }

    public function test_generate_melewati_warga_nonaktif(): void
    {
        $this->dewi->update(['is_verified' => false]);

        $this->actingAs($this->admin)->post(route('admin.dues.generate'), [
            'month_year' => $this->period,
            'amount'     => '50000',
        ]);

        $this->assertSame(2, Due::count());
        $this->assertDatabaseMissing('dues', ['user_id' => $this->dewi->id]);
    }

    public function test_generate_menolak_periode_atau_nominal_tidak_valid(): void
    {
        $this->actingAs($this->admin)->post(route('admin.dues.generate'), ['month_year' => '2026-13', 'amount' => '10'])
            ->assertSessionHasErrors(['month_year', 'amount']);

        $this->assertDatabaseCount('dues', 0);
    }

    // ───────── Tagihan manual ─────────

    public function test_admin_menambah_tagihan_lunas_dengan_nominal_berformat_titik(): void
    {
        $this->actingAs($this->admin)->post(route('admin.dues.store'), [
            'user_id'      => $this->siti->id,
            'month_year'   => $this->period,
            'amount'       => '75.000',
            'status'       => 'paid',
            'payment_date' => now()->toDateString(),
        ])->assertRedirect(route('admin.dues.index', ['period' => $this->period]));

        $due = Due::firstOrFail();
        $this->assertSame(75000, $due->amount);
        $this->assertSame(DueStatus::Paid, $due->status);
        $this->assertSame($this->admin->id, $due->recorded_by);
    }

    public function test_status_lunas_wajib_tanggal_bayar_dan_tidak_boleh_masa_depan(): void
    {
        $base = ['user_id' => $this->siti->id, 'month_year' => $this->period, 'amount' => '50000', 'status' => 'paid'];

        $this->actingAs($this->admin)->post(route('admin.dues.store'), $base)
            ->assertSessionHasErrors('payment_date');

        $this->actingAs($this->admin)->post(route('admin.dues.store'), $base + ['payment_date' => now()->addDay()->toDateString()])
            ->assertSessionHasErrors('payment_date');

        $this->assertDatabaseCount('dues', 0);
    }

    public function test_tanggal_bayar_diabaikan_untuk_status_belum_lunas(): void
    {
        $this->actingAs($this->admin)->post(route('admin.dues.store'), [
            'user_id'      => $this->siti->id,
            'month_year'   => $this->period,
            'amount'       => '50000',
            'status'       => 'unpaid',
            'payment_date' => now()->toDateString(),
        ]);

        $this->assertNull(Due::firstOrFail()->payment_date);
    }

    public function test_tagihan_ganda_untuk_warga_dan_periode_yang_sama_ditolak(): void
    {
        $this->makeDue($this->siti);

        $this->actingAs($this->admin)->post(route('admin.dues.store'), [
            'user_id'    => $this->siti->id,
            'month_year' => $this->period,
            'amount'     => '50000',
            'status'     => 'unpaid',
        ])->assertSessionHasErrors('month_year');

        $this->assertDatabaseCount('dues', 1);
    }

    // ───────── Pelunasan, edit, hapus ─────────

    public function test_tandai_lunas_dan_batalkan(): void
    {
        $due = $this->makeDue($this->siti);

        $this->actingAs($this->admin)->post(route('admin.dues.pay', $due))->assertRedirect();

        $due->refresh();
        $this->assertSame(DueStatus::Paid, $due->status);
        $this->assertNotNull($due->payment_date, 'payment_date harus terisi saat iuran ditandai lunas');
        $this->assertTrue($due->payment_date->isToday());
        $this->assertSame($this->admin->id, $due->recorded_by);

        $this->actingAs($this->admin)->post(route('admin.dues.unpay', $due))->assertRedirect();

        $due->refresh();
        $this->assertSame(DueStatus::Unpaid, $due->status);
        $this->assertNull($due->payment_date);
    }

    public function test_admin_mengubah_nominal_dan_status(): void
    {
        $due = $this->makeDue($this->siti);

        $this->actingAs($this->admin)->put(route('admin.dues.update', $due), [
            'amount'       => '60.000',
            'status'       => 'paid',
            'payment_date' => now()->toDateString(),
        ])->assertRedirect(route('admin.dues.index', ['period' => $this->period]));

        $due->refresh();
        $this->assertSame(60000, $due->amount);
        $this->assertSame(DueStatus::Paid, $due->status);
    }

    public function test_admin_menghapus_tagihan(): void
    {
        $due = $this->makeDue($this->siti);

        $this->actingAs($this->admin)->delete(route('admin.dues.destroy', $due))->assertRedirect();

        $this->assertModelMissing($due);
    }

    // ───────── Tampilan & akses ─────────

    public function test_admin_dapat_mencari_dan_memfilter_di_halaman_iuran(): void
    {
        $this->makeDue($this->siti);
        $this->makeDue($this->agus, ['status' => DueStatus::Paid, 'payment_date' => now()->toDateString()]);

        $this->actingAs($this->admin)->get(route('admin.dues.index', ['period' => $this->period]))
            ->assertOk()->assertSee('Siti Aminah')->assertSee('Agus Prasetyo');

        $this->actingAs($this->admin)->get(route('admin.dues.index', ['period' => $this->period, 'q' => 'siti']))
            ->assertOk()->assertSee('Siti Aminah')->assertDontSee('Agus Prasetyo');

        $this->actingAs($this->admin)->get(route('admin.dues.index', ['period' => $this->period, 'status' => 'paid']))
            ->assertOk()->assertSee('Agus Prasetyo')->assertDontSee('Siti Aminah');
    }

    public function test_warga_tidak_boleh_mengakses_manajemen_iuran(): void
    {
        $due = $this->makeDue($this->siti);

        $this->actingAs($this->siti)->get(route('admin.dues.index'))->assertForbidden();
        $this->actingAs($this->siti)->post(route('admin.dues.pay', $due))->assertForbidden();
        $this->actingAs($this->siti)->post(route('admin.dues.generate'), [
            'month_year' => $this->period, 'amount' => '50000',
        ])->assertForbidden();
    }

    public function test_warga_hanya_melihat_iuran_miliknya(): void
    {
        $this->makeDue($this->siti, ['amount' => 75000]);
        $this->makeDue($this->agus, ['amount' => 60000]);

        $this->actingAs($this->siti)->get(route('warga.dues.index'))
            ->assertOk()
            ->assertSee('Rp 75.000')
            ->assertDontSee('Rp 60.000');
    }

    // ───────── Perhitungan ringkasan ─────────

    public function test_ringkasan_periode_dihitung_dengan_benar(): void
    {
        $this->makeDue($this->siti, ['status' => DueStatus::Paid, 'payment_date' => now()->toDateString()]);
        $this->makeDue($this->agus);
        $this->makeDue($this->dewi, ['amount' => 25000]);

        $summary = app(\App\Services\DueService::class)->periodSummary($this->period);

        $this->assertSame(3, $summary['total']);
        $this->assertSame(1, $summary['paid']);
        $this->assertSame(2, $summary['unpaid']);
        $this->assertSame(125000, $summary['billed']);
        $this->assertSame(50000, $summary['collected']);
        $this->assertSame(75000, $summary['outstanding']);
        $this->assertSame(33, $summary['rate']);
    }
}