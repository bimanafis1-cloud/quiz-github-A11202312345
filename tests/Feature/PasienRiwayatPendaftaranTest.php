<?php

namespace Tests\Feature;

use App\Models\DaftarPoli;
use App\Models\JadwalPeriksa;
use App\Models\Obat;
use App\Models\Periksa;
use App\Models\Poli;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PasienRiwayatPendaftaranTest extends TestCase
{
    use RefreshDatabase;

    public function test_patient_sees_only_own_registrations_in_latest_first_order_with_status(): void
    {
        $poli = Poli::create(['nama_poli' => 'Umum']);
        $dokter = User::factory()->create(['nama' => 'Dr. Sari', 'role' => 'dokter', 'id_poli' => $poli->id]);
        $pasien = User::factory()->create(['role' => 'pasien']);
        $otherPatient = User::factory()->create(['nama' => 'Pasien Lain', 'role' => 'pasien']);
        $jadwal = JadwalPeriksa::create([
            'id_dokter' => $dokter->id,
            'hari' => 'Senin',
            'jam_mulai' => '08:00',
            'jam_selesai' => '12:00',
        ]);
        $older = $this->createRegistration($pasien, $jadwal, 1);
        $newer = $this->createRegistration($pasien, $jadwal, 2);
        $otherRegistration = $this->createRegistration($otherPatient, $jadwal, 3);

        DB::table('daftar_poli')->where('id', $older->id)->update(['created_at' => '2026-10-01 09:00:00']);
        DB::table('daftar_poli')->where('id', $newer->id)->update(['created_at' => '2026-10-02 09:00:00']);

        Periksa::create([
            'id_daftar_poli' => $newer->id,
            'tgl_periksa' => '2026-10-03 09:00:00',
            'catatan' => 'Istirahat cukup',
            'biaya_periksa' => 150000,
        ]);

        $response = $this->actingAs($pasien)->get(route('pasien.riwayat.index'));

        $response->assertOk()
            ->assertSeeText('Umum')
            ->assertSeeText('Dr. Sari')
            ->assertSeeText('Senin')
            ->assertSeeText('Sudah Diperiksa')
            ->assertSeeText('Menunggu Pemeriksaan')
            ->assertDontSeeText('Pasien Lain');

        $newerRegistrationPosition = strpos($response->getContent(), '02 Oct 2026');
        $olderRegistrationPosition = strpos($response->getContent(), '01 Oct 2026');

        $this->assertNotFalse($newerRegistrationPosition);
        $this->assertNotFalse($olderRegistrationPosition);
        $this->assertTrue($newerRegistrationPosition < $olderRegistrationPosition);
        $this->assertDatabaseHas('daftar_poli', ['id' => $otherRegistration->id]);
    }

    public function test_patient_can_view_examined_registration_details_but_not_another_patients(): void
    {
        $poli = Poli::create(['nama_poli' => 'Umum']);
        $dokter = User::factory()->create(['nama' => 'Dr. Sari', 'role' => 'dokter', 'id_poli' => $poli->id]);
        $pasien = User::factory()->create(['role' => 'pasien']);
        $otherPatient = User::factory()->create(['role' => 'pasien']);
        $jadwal = JadwalPeriksa::create([
            'id_dokter' => $dokter->id,
            'hari' => 'Senin',
            'jam_mulai' => '08:00',
            'jam_selesai' => '12:00',
        ]);
        $owned = $this->createRegistration($pasien, $jadwal, 1);
        $other = $this->createRegistration($otherPatient, $jadwal, 2);
        $periksa = Periksa::create([
            'id_daftar_poli' => $owned->id,
            'tgl_periksa' => '2026-10-03 09:00:00',
            'catatan' => 'Minum obat sesuai aturan.',
            'biaya_periksa' => 155000,
        ]);
        $obat = Obat::create(['nama_obat' => 'Parasetamol', 'kemasan' => 'Tablet', 'harga' => 5000]);
        $periksa->detailPeriksas()->create(['id_obat' => $obat->id]);

        $this->actingAs($pasien)
            ->get(route('pasien.riwayat.show', $owned->id))
            ->assertOk()
            ->assertSeeText('Catatan Dokter')
            ->assertSeeText('Minum obat sesuai aturan.')
            ->assertSeeText('Parasetamol')
            ->assertSeeText('Rp 155.000');

        $this->get(route('pasien.riwayat.show', $other->id))->assertNotFound();
    }

    public function test_patient_cannot_open_details_before_examination_or_access_history_as_another_role(): void
    {
        $poli = Poli::create(['nama_poli' => 'Umum']);
        $dokter = User::factory()->create(['role' => 'dokter', 'id_poli' => $poli->id]);
        $pasien = User::factory()->create(['role' => 'pasien']);
        $jadwal = JadwalPeriksa::create([
            'id_dokter' => $dokter->id,
            'hari' => 'Senin',
            'jam_mulai' => '08:00',
            'jam_selesai' => '12:00',
        ]);
        $daftar = $this->createRegistration($pasien, $jadwal, 1);

        $this->actingAs($pasien)
            ->get(route('pasien.riwayat.show', $daftar->id))
            ->assertNotFound();

        $this->actingAs($dokter)
            ->get(route('pasien.riwayat.index'))
            ->assertForbidden();
    }

    private function createRegistration(User $pasien, JadwalPeriksa $jadwal, int $number): DaftarPoli
    {
        return DaftarPoli::create([
            'id_pasien' => $pasien->id,
            'id_jadwal' => $jadwal->id,
            'keluhan' => 'Demam',
            'no_antrian' => $number,
        ]);
    }
}
