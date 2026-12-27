<?php

namespace Tests\Feature;

use App\Models\Obat;
use App\Models\Poli;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminExportTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $poli = Poli::create(['nama_poli' => 'Umum']);
        User::factory()->create(['nama' => 'Dr. Sari', 'role' => 'dokter', 'id_poli' => $poli->id]);
        User::factory()->create(['nama' => 'Budi Pasien', 'role' => 'pasien']);
        Obat::create(['nama_obat' => 'Parasetamol', 'kemasan' => 'Tablet', 'stok' => 12, 'harga' => 5000]);
        $this->actingAs(User::factory()->create(['role' => 'admin']));
    }

    public function test_admin_can_export_doctors_patients_and_medicines_to_excel_and_pdf(): void
    {
        $downloads = [
            ['admin.dokter.export.excel', 'data-dokter.xlsx'],
            ['admin.dokter.export.pdf', 'data-dokter.pdf'],
            ['admin.pasien.export.excel', 'data-pasien.xlsx'],
            ['admin.pasien.export.pdf', 'data-pasien.pdf'],
            ['admin.obat.export.excel', 'data-obat.xlsx'],
            ['admin.obat.export.pdf', 'data-obat.pdf'],
        ];

        foreach ($downloads as [$route, $filename]) {
            $this->get(route($route))
                ->assertOk()
                ->assertDownload($filename);
        }
    }

    public function test_export_buttons_are_available_from_each_admin_data_page(): void
    {
        $this->get(route('admin.dokter.index'))
            ->assertOk()
            ->assertSee(route('admin.dokter.export.excel'))
            ->assertSee(route('admin.dokter.export.pdf'));

        $this->get(route('admin.pasien.index'))
            ->assertOk()
            ->assertSee(route('admin.pasien.export.excel'))
            ->assertSee(route('admin.pasien.export.pdf'));

        $this->get(route('obat.index'))
            ->assertOk()
            ->assertSee(route('admin.obat.export.excel'))
            ->assertSee(route('admin.obat.export.pdf'))
            ->assertSeeText('Stok');
    }

    public function test_non_admin_cannot_download_admin_exports(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'pasien']))
            ->get(route('admin.obat.export.pdf'))
            ->assertForbidden();
    }
}
