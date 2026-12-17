<?php

namespace Tests\Feature;

use App\Enums\ComplaintStatus;
use App\Models\Complaint;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use Illuminate\Filesystem\FilesystemAdapter;


class ComplaintTest extends TestCase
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
        Storage::fake('local');

        $this->admin = User::where('nik', '3372000000000001')->firstOrFail();
        $this->siti = User::where('nik', '3372000000000002')->firstOrFail();
        $this->agus = User::where('nik', '3372000000000003')->firstOrFail();
    }

    private function localDisk(): FilesystemAdapter
    {
        /** @var FilesystemAdapter $disk */
        $disk = Storage::disk('local');

        return $disk;
    }

    private function makeComplaint(User $user, array $overrides = []): Complaint
    {
        return Complaint::create(array_merge([
            'user_id' => $user->id,
            'title' => 'Lampu jalan mati',
            'description' => 'Lampu jalan di depan rumah nomor 5 mati sejak seminggu lalu.',
            'photo' => null,
            'status' => ComplaintStatus::Pending,
        ], $overrides));
    }

    /** PNG 1x1 piksel yang valid, untuk menguji penyajian foto. */
    private function putPng(string $path): void
    {
        Storage::disk('local')->put(
            $path,
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==')
        );
    }

    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Saluran air tersumbat',
            'description' => 'Saluran air di Gang Melati tersumbat sampah dan menggenang.',
            'photo' => UploadedFile::fake()->image('bukti.jpg', 800, 600)->size(500),
        ], $overrides);
    }

    // ───────── Warga: membuat laporan ─────────

    public function test_warga_dapat_membuat_laporan_dengan_foto(): void
    {
        $this->actingAs($this->siti)->post(route('warga.complaints.store'), $this->validPayload())
            ->assertRedirect();

        $complaint = Complaint::firstOrFail();

        $this->assertSame($this->siti->id, $complaint->user_id);
        $this->assertSame(ComplaintStatus::Pending, $complaint->status);
        $this->assertNotNull($complaint->photo);
        $this->localDisk()->assertExists($complaint->photo);
    }

    public function test_foto_wajib_dilampirkan(): void
    {
        $this->actingAs($this->siti)->post(route('warga.complaints.store'), $this->validPayload(['photo' => null]))
            ->assertSessionHasErrors('photo');

        $this->assertDatabaseCount('complaints', 0);
    }

    public function test_berkas_selain_gambar_ditolak(): void
    {
        $pdf = UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf');
        $php = UploadedFile::fake()->create('shell.php', 10, 'text/x-php');

        $this->actingAs($this->siti)->post(route('warga.complaints.store'), $this->validPayload(['photo' => $pdf]))
            ->assertSessionHasErrors('photo');
        $this->actingAs($this->siti)->post(route('warga.complaints.store'), $this->validPayload(['photo' => $php]))
            ->assertSessionHasErrors('photo');

        $this->assertDatabaseCount('complaints', 0);
    }

    public function test_foto_terlalu_besar_ditolak(): void
    {
        $huge = UploadedFile::fake()->image('besar.jpg')->size(6000); // 6 MB > batas 5 MB

        $this->actingAs($this->siti)->post(route('warga.complaints.store'), $this->validPayload(['photo' => $huge]))
            ->assertSessionHasErrors('photo');
    }

    public function test_warga_dibatasi_laporan_per_hari(): void
    {
        foreach (range(1, 5) as $i) {
            $this->makeComplaint($this->siti, ['title' => "Laporan nomor {$i}"]);
        }

        $this->actingAs($this->siti)->post(route('warga.complaints.store'), $this->validPayload())
            ->assertSessionHasErrors('title');

        $this->assertDatabaseCount('complaints', 5);
    }

    // ───────── Warga: melihat laporan ─────────

    public function test_warga_hanya_melihat_laporan_miliknya(): void
    {
        $this->makeComplaint($this->siti, ['title' => 'Laporan milik Siti']);
        $this->makeComplaint($this->agus, ['title' => 'Laporan milik Agus']);

        $this->actingAs($this->siti)->get(route('warga.complaints.index'))
            ->assertOk()
            ->assertSee('Laporan milik Siti')
            ->assertDontSee('Laporan milik Agus');
    }

    public function test_warga_tidak_boleh_membuka_laporan_orang_lain(): void
    {
        $other = $this->makeComplaint($this->agus);

        $this->actingAs($this->siti)->get(route('warga.complaints.show', $other))->assertForbidden();
    }

    // ───────── Akses foto ─────────

    public function test_akses_foto_dibatasi_pemilik_dan_admin(): void
    {
        $this->putPng('complaints/bukti.png');
        $complaint = $this->makeComplaint($this->siti, ['photo' => 'complaints/bukti.png']);

        // Agus perlu berstatus aktif agar bisa berperan sebagai "warga lain"
        $this->agus->update(['password' => 'password', 'claimed_at' => now()]);

        $url = route('complaints.photo', $complaint);

        $this->actingAs($this->siti)->get($url)->assertOk();        // pemilik
        $this->actingAs($this->admin)->get($url)->assertOk();       // admin
        $this->actingAs($this->agus)->get($url)->assertForbidden(); // warga lain
    }

    public function test_tamu_tidak_bisa_membuka_foto(): void
    {
        $this->putPng('complaints/bukti.png');
        $complaint = $this->makeComplaint($this->agus, ['photo' => 'complaints/bukti.png']);

        $this->get(route('complaints.photo', $complaint))->assertRedirect(route('login'));
    }

    // ───────── Admin ─────────

    public function test_warga_tidak_boleh_mengakses_halaman_admin_pengaduan(): void
    {
        $complaint = $this->makeComplaint($this->siti);

        $this->actingAs($this->siti)->get(route('admin.complaints.index'))->assertForbidden();
        $this->actingAs($this->siti)->patch(route('admin.complaints.status', $complaint), ['status' => 'resolved'])
            ->assertForbidden();
    }

    public function test_admin_dapat_melihat_daftar_dan_detail(): void
    {
        $complaint = $this->makeComplaint($this->siti, ['title' => 'Pohon tumbang di jalan']);

        $this->actingAs($this->admin)->get(route('admin.complaints.index'))->assertOk()->assertSee('Pohon tumbang di jalan');
        $this->actingAs($this->admin)->get(route('admin.complaints.show', $complaint))->assertOk()->assertSee('Siti Aminah');
    }

    public function test_admin_mengubah_status_dan_resolved_at_terkelola(): void
    {
        $complaint = $this->makeComplaint($this->siti);

        $this->actingAs($this->admin)->patch(route('admin.complaints.status', $complaint), ['status' => 'process'])
            ->assertRedirect();
        $complaint->refresh();
        $this->assertSame(ComplaintStatus::Process, $complaint->status);
        $this->assertNull($complaint->resolved_at);

        $this->actingAs($this->admin)->patch(route('admin.complaints.status', $complaint), ['status' => 'resolved']);
        $complaint->refresh();
        $this->assertSame(ComplaintStatus::Resolved, $complaint->status);
        $this->assertNotNull($complaint->resolved_at);

        $this->actingAs($this->admin)->patch(route('admin.complaints.status', $complaint), ['status' => 'process']);
        $this->assertNull($complaint->fresh()->resolved_at);
    }

    public function test_status_tidak_valid_ditolak(): void
    {
        $complaint = $this->makeComplaint($this->siti);

        $this->actingAs($this->admin)->patch(route('admin.complaints.status', $complaint), ['status' => 'selesai-banget'])
            ->assertSessionHasErrors('status');
    }

    // ───────── Kebersihan file ─────────

    public function test_menghapus_warga_ikut_menghapus_foto_pengaduannya(): void
    {
        $this->putPng('complaints/milik-agus.png');
        $this->makeComplaint($this->agus, ['photo' => 'complaints/milik-agus.png']);

        $this->actingAs($this->admin)->delete(route('admin.residents.destroy', $this->agus))
            ->assertRedirect(route('admin.residents.index'));

        $this->assertDatabaseCount('complaints', 0);
        $this->localDisk()->assertMissing('complaints/milik-agus.png');
    }

    
}