<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class ResidentManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->seed();

        $this->admin = User::where('nik', '3372000000000001')->firstOrFail();
    }

    public function test_warga_tidak_boleh_mengakses_data_warga(): void
    {
        $siti = User::where('nik', '3372000000000002')->firstOrFail();

        $this->actingAs($siti)->get(route('admin.residents.index'))->assertForbidden();
    }

    public function test_admin_dapat_melihat_dan_mencari_warga(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.residents.index'))
            ->assertOk()
            ->assertSee('Siti Aminah')
            ->assertSee('Agus Prasetyo');

        $this->actingAs($this->admin)
            ->get(route('admin.residents.index', ['q' => 'siti']))
            ->assertOk()
            ->assertSee('Siti Aminah')
            ->assertDontSee('Agus Prasetyo');

        $this->actingAs($this->admin)
            ->get(route('admin.residents.index', ['status' => 'unclaimed']))
            ->assertOk()
            ->assertSee('Agus Prasetyo')
            ->assertDontSee('Siti Aminah');
    }

    public function test_admin_menambah_warga_dengan_nomor_ternormalisasi_dan_password_null(): void
    {
        $this->actingAs($this->admin)->post(route('admin.residents.store'), [
            'nik'     => '3372000000000020',
            'name'    => 'Rina Wulandari',
            'phone'   => '+62 812-0000-0020',
            'email'   => '',
            'address' => 'Jl. Melati No. 20',
        ])->assertRedirect(route('admin.residents.index'));

        $resident = User::where('nik', '3372000000000020')->firstOrFail();

        $this->assertSame('6281200000020', $resident->phone);
        $this->assertNull($resident->password);
        $this->assertNull($resident->claimed_at);
        $this->assertNull($resident->email);
        $this->assertTrue($resident->is_verified);
        $this->assertTrue($resident->isWarga());
    }

    public function test_nik_ganda_ditolak(): void
    {
        $this->actingAs($this->admin)->post(route('admin.residents.store'), [
            'nik'     => '3372000000000002',
            'name'    => 'Orang Lain',
            'phone'   => '081200000099',
            'address' => 'Jl. Contoh',
        ])->assertSessionHasErrors('nik');
    }

    public function test_nik_warga_yang_sudah_aktif_tidak_bisa_diubah(): void
    {
        $siti = User::where('nik', '3372000000000002')->firstOrFail();

        $this->actingAs($this->admin)->put(route('admin.residents.update', $siti), [
            'nik'     => '3372000000000099',
            'name'    => 'Siti Baru',
            'phone'   => '081200000002',
            'email'   => 'siti@sira.test',
            'address' => 'Alamat baru',
        ])->assertRedirect(route('admin.residents.index'));

        $siti->refresh();
        $this->assertSame('3372000000000002', $siti->nik);
        $this->assertSame('Siti Baru', $siti->name);
    }

    public function test_admin_dapat_menonaktifkan_dan_mengaktifkan_akun(): void
    {
        $agus = User::where('nik', '3372000000000003')->firstOrFail();

        $this->actingAs($this->admin)->patch(route('admin.residents.toggle', $agus))->assertRedirect();
        $this->assertFalse($agus->fresh()->is_verified);

        $this->actingAs($this->admin)->patch(route('admin.residents.toggle', $agus))->assertRedirect();
        $this->assertTrue($agus->fresh()->is_verified);
    }

    public function test_reset_klaim_menghapus_password_dan_status_aktivasi(): void
    {
        $siti = User::where('nik', '3372000000000002')->firstOrFail();
        $this->assertTrue($siti->isClaimed());

        $this->actingAs($this->admin)->post(route('admin.residents.reset-claim', $siti))->assertRedirect();

        $siti->refresh();
        $this->assertNull($siti->password);
        $this->assertNull($siti->claimed_at);
    }

    public function test_admin_dapat_menghapus_warga(): void
    {
        $agus = User::where('nik', '3372000000000003')->firstOrFail();

        $this->actingAs($this->admin)->delete(route('admin.residents.destroy', $agus))
            ->assertRedirect(route('admin.residents.index'));

        $this->assertModelMissing($agus);
    }

    public function test_admin_tidak_bisa_mengedit_akun_admin_lewat_menu_warga(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.residents.edit', $this->admin->id))
            ->assertNotFound();
    }

    public function test_import_csv_menyimpan_baris_valid_dan_melaporkan_yang_salah(): void
    {
        $csv = "nik,nama,no_wa,alamat,email\n"
            ."3372000000000010,Rina,081200000010,Jl. A,\n"
            ."3372000000000011,Tono,+62 812-0000-0011,Jl. B,tono@mail.test\n"
            ."123,Salah NIK,0812,Jl. C,\n";

        $file = UploadedFile::fake()->createWithContent('warga.csv', $csv);

        $this->actingAs($this->admin)
            ->post(route('admin.residents.import.store'), ['file' => $file])
            ->assertRedirect(route('admin.residents.import'))
            ->assertSessionHas('import_report.created', 2)
            ->assertSessionHas('import_report.skipped', 1);

        $this->assertDatabaseHas('users', ['nik' => '3372000000000010', 'phone' => '6281200000010']);
        $this->assertDatabaseHas('users', ['nik' => '3372000000000011', 'phone' => '6281200000011']);
        $this->assertDatabaseMissing('users', ['nik' => '123']);
    }

    public function test_import_menolak_file_tanpa_kolom_wajib(): void
    {
        $file = UploadedFile::fake()->createWithContent('salah.csv', "foo,bar\n1,2\n");

        $this->actingAs($this->admin)
            ->post(route('admin.residents.import.store'), ['file' => $file])
            ->assertSessionHasErrors('file');
    }

    public function test_template_import_dapat_diunduh(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.residents.import.template'))
            ->assertOk();
    }
}