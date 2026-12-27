<?php

namespace Tests\Feature;

use App\Models\Poli;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfilePasswordTest extends TestCase
{
    use RefreshDatabase;

    public function test_each_role_can_open_the_password_page_and_change_its_password(): void
    {
        $poli = Poli::create(['nama_poli' => 'Umum']);

        foreach (['admin', 'dokter', 'pasien'] as $role) {
            $user = User::factory()->create([
                'nama' => 'Akun ' . ucfirst($role),
                'role' => $role,
                'email' => $role . '@example.test',
                'password' => 'password',
                'alamat' => 'Semarang',
                'no_ktp' => '1234567890123456',
                'no_hp' => '08123456789',
                'no_rm' => $role === 'pasien' ? 'RM-001' : null,
                'id_poli' => $role === 'dokter' ? $poli->id : null,
            ]);

            $this->actingAs($user)
                ->get(route('profile.edit'))
                ->assertOk()
                ->assertSeeText('Akun ' . ucfirst($role))
                ->assertSeeText($role . '@example.test')
                ->assertSeeText('1234567890123456')
                ->assertSeeText('08123456789')
                ->assertSeeText('Semarang')
                ->assertSeeText('Password Lama')
                ->assertSeeText('Password Baru')
                ->assertSeeText('Konfirmasi Password Baru');

            if ($role === 'dokter') {
                $this->get(route('profile.edit'))
                    ->assertSeeText('Poli')
                    ->assertSeeText('Umum');
            }

            if ($role === 'pasien') {
                $this->get(route('profile.edit'))
                    ->assertSeeText('No. Rekam Medis')
                    ->assertSeeText('RM-001');
            }

            $this->put(route('profile.update'), [
                'password_lama' => 'password',
                'password_baru' => 'StrongPass123!',
                'password_baru_confirmation' => 'StrongPass123!',
            ])->assertRedirect(route('profile.edit'))
                ->assertSessionHas('success', 'Password berhasil diperbarui.');

            $this->assertTrue(Hash::check('StrongPass123!', $user->fresh()->password));
        }
    }

    public function test_password_change_reports_incorrect_old_password_and_confirmation_errors(): void
    {
        $user = User::factory()->create(['role' => 'pasien', 'password' => 'password']);

        $this->actingAs($user)
            ->from(route('profile.edit'))
            ->put(route('profile.update'), [
                'password_lama' => 'wrong-password',
                'password_baru' => 'StrongPass123!',
                'password_baru_confirmation' => 'DifferentPass123!',
            ])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHasErrors(['password_lama', 'password_baru_confirmation']);

        $this->assertTrue(Hash::check('password', $user->fresh()->password));
    }

    public function test_new_password_works_after_logout_and_old_password_is_rejected(): void
    {
        $user = User::factory()->create([
            'role' => 'admin',
            'email' => 'admin@example.test',
            'password' => 'OldPassword123',
        ]);

        $this->actingAs($user)
            ->put(route('profile.update'), [
                'password_lama' => 'OldPassword123',
                'password_baru' => 'NewPassword123',
                'password_baru_confirmation' => 'NewPassword123',
            ])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHas('success', 'Password berhasil diperbarui.');

        $this->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->post(route('login'), [
            'email' => 'admin@example.test',
            'password' => 'OldPassword123',
        ])
            ->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post(route('login'), [
            'email' => 'admin@example.test',
            'password' => 'NewPassword123',
        ])
            ->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($user);
    }
}
