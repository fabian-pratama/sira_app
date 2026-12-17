<?php

namespace Tests\Feature;

use App\Enums\LetterStatus;
use App\Enums\LetterType;
use App\Models\LetterRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LetterRequestTest extends TestCase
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

    private function makeLetter(User $user, array $overrides = []): LetterRequest
    {
        return LetterRequest::create(array_merge([
            'user_id'     => $user->id,
            'letter_type' => LetterType::Ktp,
            'purpose'     => 'Perpanjangan KTP',
            'status'      => LetterStatus::Pending,
        ], $overrides));
    }

    // ───────── Warga ─────────

    public function test_warga_dapat_mengajukan_surat(): void
    {
        $this->actingAs($this->siti)->post(route('warga.letters.store'), [
            'letter_type' => 'ktp',
            'purpose'     => 'Perpanjangan KTP yang habis masa berlaku',
        ])->assertRedirect();

        $this->assertDatabaseHas('letter_requests', [
            'user_id'     => $this->siti->id,
            'letter_type' => 'ktp',
            'status'      => 'pending',
        ]);
    }

    public function test_pengajuan_tidak_valid_ditolak(): void
    {
        $this->actingAs($this->siti)->post(route('warga.letters.store'), [
            'letter_type' => 'tidak-ada',
            'purpose'     => 'abc',
        ])->assertSessionHasErrors(['letter_type', 'purpose']);

        $this->assertDatabaseCount('letter_requests', 0);
    }

    public function test_warga_dibatasi_jumlah_pengajuan_yang_menunggu(): void
    {
        foreach (range(1, 3) as $i) {
            $this->makeLetter($this->siti);
        }

        $this->actingAs($this->siti)->post(route('warga.letters.store'), [
            'letter_type' => 'skck',
            'purpose'     => 'Melamar pekerjaan baru',
        ])->assertSessionHasErrors('letter_type');

        $this->assertDatabaseCount('letter_requests', 3);
    }

    public function test_warga_hanya_melihat_surat_miliknya(): void
    {
        $this->makeLetter($this->siti, ['purpose' => 'Keperluan milik Siti']);
        $this->makeLetter($this->agus, ['purpose' => 'Keperluan milik Agus']);

        $this->actingAs($this->siti)->get(route('warga.letters.index'))
            ->assertOk()
            ->assertSee('Keperluan milik Siti')
            ->assertDontSee('Keperluan milik Agus');
    }

    public function test_warga_tidak_boleh_membuka_detail_surat_orang_lain(): void
    {
        $letterAgus = $this->makeLetter($this->agus);

        $this->actingAs($this->siti)->get(route('warga.letters.show', $letterAgus))->assertForbidden();
    }

    public function test_warga_tidak_boleh_mengakses_halaman_admin_surat(): void
    {
        $this->actingAs($this->siti)->get(route('admin.letters.index'))->assertForbidden();
    }

    // ───────── Admin ─────────

    public function test_admin_menyetujui_dan_nomor_surat_berurutan(): void
    {
        $first  = $this->makeLetter($this->siti);
        $second = $this->makeLetter($this->siti, ['letter_type' => LetterType::Skck]);

        $this->actingAs($this->admin)->post(route('admin.letters.approve', $first))
            ->assertRedirect(route('admin.letters.show', $first));

        $first->refresh();
        $this->assertSame(LetterStatus::Approved, $first->status);
        $this->assertSame($this->admin->id, $first->processed_by);
        $this->assertNotNull($first->processed_at);
        $this->assertMatchesRegularExpression(
            '/^001\/RT\.'.preg_quote(config('sira.rt.rt'), '/').'\/RW\.'.preg_quote(config('sira.rt.rw'), '/').'\/[IVX]+\/\d{4}$/',
            $first->letter_number
        );

        $this->actingAs($this->admin)->post(route('admin.letters.approve', $second));
        $this->assertStringStartsWith('002/', $second->fresh()->letter_number);
    }

    public function test_menolak_wajib_menyertakan_alasan(): void
    {
        $letter = $this->makeLetter($this->siti);

        $this->actingAs($this->admin)->post(route('admin.letters.reject', $letter), ['admin_note' => ''])
            ->assertSessionHasErrors('admin_note');
        $this->assertSame(LetterStatus::Pending, $letter->fresh()->status);

        $this->actingAs($this->admin)->post(route('admin.letters.reject', $letter), ['admin_note' => 'Data KK belum dilampirkan'])
            ->assertRedirect(route('admin.letters.show', $letter));

        $letter->refresh();
        $this->assertSame(LetterStatus::Rejected, $letter->status);
        $this->assertSame('Data KK belum dilampirkan', $letter->admin_note);
        $this->assertNull($letter->letter_number);
    }

    public function test_pengajuan_yang_sudah_diproses_tidak_bisa_diproses_lagi(): void
    {
        $letter = $this->makeLetter($this->siti);

        $this->actingAs($this->admin)->post(route('admin.letters.approve', $letter));
        $this->actingAs($this->admin)->post(route('admin.letters.approve', $letter))
            ->assertSessionHas('error');
    }

    public function test_admin_dapat_melihat_daftar_dan_detail_pengajuan(): void
    {
        $letter = $this->makeLetter($this->siti);

        $this->actingAs($this->admin)->get(route('admin.letters.index'))->assertOk()->assertSee('Siti Aminah');
        $this->actingAs($this->admin)->get(route('admin.letters.show', $letter))->assertOk()->assertSee('Siti Aminah');
    }

    // ───────── PDF ─────────

    public function test_pemilik_dapat_mencetak_pdf_surat_yang_disetujui(): void
    {
        $letter = $this->makeLetter($this->siti);
        $this->actingAs($this->admin)->post(route('admin.letters.approve', $letter));

        $response = $this->actingAs($this->siti)->get(route('letters.pdf', $letter));
        $response->assertOk();
        $this->assertStringContainsString('application/pdf', $response->headers->get('Content-Type'));

        $download = $this->actingAs($this->siti)->get(route('letters.pdf', ['letter' => $letter, 'download' => 1]));
        $download->assertOk();
        $this->assertStringContainsString('attachment', $download->headers->get('Content-Disposition'));

        $this->actingAs($this->admin)->get(route('letters.pdf', $letter))->assertOk();
    }

    public function test_pdf_tidak_tersedia_untuk_surat_yang_belum_disetujui(): void
    {
        $pending = $this->makeLetter($this->siti);

        $this->actingAs($this->siti)->get(route('letters.pdf', $pending))->assertForbidden();
        $this->actingAs($this->admin)->get(route('letters.pdf', $pending))->assertForbidden();
    }

    public function test_pdf_milik_warga_lain_tidak_bisa_dibuka(): void
    {
        $letter = $this->makeLetter($this->agus);
        $this->actingAs($this->admin)->post(route('admin.letters.approve', $letter));

        $this->actingAs($this->siti)->get(route('letters.pdf', $letter))->assertForbidden();
    }
}