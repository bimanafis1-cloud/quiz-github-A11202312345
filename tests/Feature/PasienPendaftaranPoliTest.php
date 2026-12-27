<?php

namespace Tests\Feature;

use App\Models\JadwalPeriksa;
use App\Models\Poli;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class PasienPendaftaranPoliTest extends TestCase
{
    use RefreshDatabase;

    public function test_patient_can_view_registration_form_and_register_for_a_schedule(): void
    {
        $poli = Poli::create(['nama_poli' => 'Umum']);
        $dokter = User::factory()->create(['role' => 'dokter', 'id_poli' => $poli->id]);
        $pasien = User::factory()->create(['role' => 'pasien', 'no_rm' => 'RM-001']);
        $jadwal = JadwalPeriksa::create([
            'id_dokter' => $dokter->id,
            'hari' => 'Senin',
            'jam_mulai' => '08:00',
            'jam_selesai' => '12:00',
        ]);

        $this->actingAs($pasien)
            ->get(route('pasien.daftar'))
            ->assertOk()
            ->assertSeeText('Pendaftaran Poli')
            ->assertSeeText('Umum')
            ->assertSeeText('Senin');

        $this->post(route('pasien.daftar.submit'), [
            'id_poli' => $poli->id,
            'id_jadwal' => $jadwal->id,
            'id_pasien' => User::factory()->create(['role' => 'pasien'])->id,
            'keluhan' => 'Demam',
        ])->assertRedirect(route('pasien.daftar'));

        $this->assertDatabaseHas('daftar_poli', [
            'id_pasien' => $pasien->id,
            'id_jadwal' => $jadwal->id,
            'keluhan' => 'Demam',
            'no_antrian' => 1,
        ]);
        $this->assertDatabaseCount('daftar_poli', 1);
    }

    public function test_patient_cannot_register_for_a_schedule_outside_the_selected_poli(): void
    {
        $poli = Poli::create(['nama_poli' => 'Umum']);
        $otherPoli = Poli::create(['nama_poli' => 'Gigi']);
        $dokter = User::factory()->create(['role' => 'dokter', 'id_poli' => $otherPoli->id]);
        $pasien = User::factory()->create(['role' => 'pasien']);
        $jadwal = JadwalPeriksa::create([
            'id_dokter' => $dokter->id,
            'hari' => 'Senin',
            'jam_mulai' => '08:00',
            'jam_selesai' => '12:00',
        ]);

        $this->actingAs($pasien)
            ->from(route('pasien.daftar'))
            ->post(route('pasien.daftar.submit'), [
                'id_poli' => $poli->id,
                'id_jadwal' => $jadwal->id,
                'keluhan' => 'Sakit gigi',
            ])
            ->assertRedirect(route('pasien.daftar'))
            ->assertSessionHasErrors(['id_jadwal']);

        $this->assertDatabaseCount('daftar_poli', 0);
    }

    public function test_queue_numbers_increment_per_schedule_and_reset_each_registration_day(): void
    {
        Carbon::setTestNow('2026-12-25 09:00:00');

        try {
            $poli = Poli::create(['nama_poli' => 'Umum']);
            $dokter = User::factory()->create(['role' => 'dokter', 'id_poli' => $poli->id]);
            $jadwal = JadwalPeriksa::create([
                'id_dokter' => $dokter->id,
                'hari' => 'Jumat',
                'jam_mulai' => '08:00',
                'jam_selesai' => '12:00',
            ]);
            $jadwalLain = JadwalPeriksa::create([
                'id_dokter' => $dokter->id,
                'hari' => 'Jumat',
                'jam_mulai' => '13:00',
                'jam_selesai' => '16:00',
            ]);

            foreach ([1, 2, 3] as $nomorAntrian) {
                $pasien = User::factory()->create(['role' => 'pasien']);

                $this->actingAs($pasien)
                    ->post(route('pasien.daftar.submit'), [
                        'id_poli' => $poli->id,
                        'id_jadwal' => $jadwal->id,
                        'keluhan' => 'Demam',
                    ])
                    ->assertRedirect(route('pasien.daftar'));

                $this->assertDatabaseHas('daftar_poli', [
                    'id_pasien' => $pasien->id,
                    'id_jadwal' => $jadwal->id,
                    'no_antrian' => $nomorAntrian,
                ]);
            }

            $pasienJadwalLain = User::factory()->create(['role' => 'pasien']);
            $this->actingAs($pasienJadwalLain)
                ->post(route('pasien.daftar.submit'), [
                    'id_poli' => $poli->id,
                    'id_jadwal' => $jadwalLain->id,
                    'keluhan' => 'Batuk',
                ])
                ->assertRedirect(route('pasien.daftar'));

            $this->assertDatabaseHas('daftar_poli', [
                'id_pasien' => $pasienJadwalLain->id,
                'id_jadwal' => $jadwalLain->id,
                'no_antrian' => 1,
            ]);

            Carbon::setTestNow('2026-12-26 09:00:00');
            $pasienHariBerikutnya = User::factory()->create(['role' => 'pasien']);
            $this->actingAs($pasienHariBerikutnya)
                ->post(route('pasien.daftar.submit'), [
                    'id_poli' => $poli->id,
                    'id_jadwal' => $jadwal->id,
                    'keluhan' => 'Demam',
                ])
                ->assertRedirect(route('pasien.daftar'));

            $this->assertDatabaseHas('daftar_poli', [
                'id_pasien' => $pasienHariBerikutnya->id,
                'id_jadwal' => $jadwal->id,
                'no_antrian' => 1,
            ]);
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_same_patient_cannot_register_twice_with_the_same_complaint_on_the_same_day(): void
    {
        Carbon::setTestNow('2026-12-25 09:00:00');

        try {
            $poli = Poli::create(['nama_poli' => 'Umum']);
            $dokter = User::factory()->create(['role' => 'dokter', 'id_poli' => $poli->id]);
            $pasien = User::factory()->create(['role' => 'pasien']);
            $jadwal = JadwalPeriksa::create([
                'id_dokter' => $dokter->id,
                'hari' => 'Jumat',
                'jam_mulai' => '08:00',
                'jam_selesai' => '12:00',
            ]);
            $dataPendaftaran = [
                'id_poli' => $poli->id,
                'id_jadwal' => $jadwal->id,
                'keluhan' => 'Demam',
            ];

            $this->actingAs($pasien)
                ->post(route('pasien.daftar.submit'), $dataPendaftaran)
                ->assertRedirect(route('pasien.daftar'));

            $this->from(route('pasien.daftar'))
                ->post(route('pasien.daftar.submit'), $dataPendaftaran)
                ->assertRedirect(route('pasien.daftar'))
                ->assertSessionHasErrors(['keluhan' => 'Anda sudah terdaftar pada jadwal ini hari ini dengan keluhan yang sama.']);

            $this->assertDatabaseCount('daftar_poli', 1);

            $this->post(route('pasien.daftar.submit'), [
                ...$dataPendaftaran,
                'keluhan' => 'Batuk',
            ])->assertRedirect(route('pasien.daftar'));

            $this->assertDatabaseHas('daftar_poli', [
                'id_pasien' => $pasien->id,
                'id_jadwal' => $jadwal->id,
                'keluhan' => 'Batuk',
                'no_antrian' => 2,
            ]);
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_only_patients_can_access_poli_registration(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'dokter']))
            ->get(route('pasien.daftar'))
            ->assertForbidden();
    }
}
