<x-layouts.app title="Ubah Password">
    <div class="mx-auto max-w-3xl space-y-6">
        <section class="rounded-2xl bg-base-100 p-6 shadow-sm">
        <div class="mb-6">
            <p class="text-sm font-semibold uppercase tracking-wide text-primary">Profil</p>
            <h1 class="mt-2 text-2xl font-bold text-base-content">Data Profil</h1>
            <p class="mt-1 text-base-content/70">Lihat data akun Anda dan ubah password.</p>
        </div>

        <div class="mb-6 flex items-center gap-4 border-b border-base-300 pb-6">
            <div class="grid h-14 w-14 shrink-0 place-items-center rounded-full bg-primary/10 text-xl font-bold text-primary">
                {{ strtoupper(substr($user->nama, 0, 1)) }}
            </div>
            <div class="min-w-0">
                <h2 class="truncate text-lg font-bold text-base-content">{{ $user->nama }}</h2>
                <p class="text-sm capitalize text-base-content/70">{{ $user->role }}</p>
            </div>
        </div>

        <dl class="grid gap-x-8 gap-y-4 sm:grid-cols-2">
            <div>
                <dt class="text-sm text-base-content/60">Email</dt>
                <dd class="mt-1 wrap-break-word font-medium">{{ $user->email ?: '-' }}</dd>
            </div>
            <div>
                <dt class="text-sm text-base-content/60">No. KTP</dt>
                <dd class="mt-1 font-medium">{{ $user->no_ktp ?: '-' }}</dd>
            </div>
            <div>
                <dt class="text-sm text-base-content/60">No. HP</dt>
                <dd class="mt-1 font-medium">{{ $user->no_hp ?: '-' }}</dd>
            </div>
            <div>
                <dt class="text-sm text-base-content/60">Alamat</dt>
                <dd class="mt-1 wrap-break-word font-medium">{{ $user->alamat ?: '-' }}</dd>
            </div>
            @if ($user->role === 'dokter')
                <div>
                    <dt class="text-sm text-base-content/60">Poli</dt>
                    <dd class="mt-1 font-medium">{{ $user->poli?->nama_poli ?: '-' }}</dd>
                </div>
            @elseif ($user->role === 'pasien')
                <div>
                    <dt class="text-sm text-base-content/60">No. Rekam Medis</dt>
                    <dd class="mt-1 font-medium">{{ $user->no_rm ?: '-' }}</dd>
                    <p class="mt-1 text-xs text-base-content/60">Dibuat otomatis oleh sistem dan tidak dapat diubah.</p>
                </div>
            @endif
        </dl>
        </section>

        <section class="rounded-2xl bg-base-100 p-6 shadow-sm">
        <div class="mb-6">
            <h2 class="text-xl font-bold text-base-content">Ganti Password</h2>
            <p class="mt-1 text-base-content/70">Gunakan password yang kuat dan mudah Anda ingat.</p>
        </div>

        <form method="POST" action="{{ route('profile.update') }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="password_lama" class="label">
                    <span class="label-text font-semibold">Password Lama</span>
                </label>
                <input id="password_lama" name="password_lama" type="password" autocomplete="current-password"
                    placeholder="Masukkan password lama"
                    class="input input-bordered w-full @error('password_lama') input-error @enderror" required>
                @error('password_lama')
                    <p class="mt-1 text-sm text-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_baru" class="label">
                    <span class="label-text font-semibold">Password Baru</span>
                </label>
                <input id="password_baru" name="password_baru" type="password" autocomplete="new-password"
                    placeholder="Masukkan password baru, minimal 8 karakter"
                    class="input input-bordered w-full @error('password_baru') input-error @enderror" required>
                @error('password_baru')
                    <p class="mt-1 text-sm text-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_baru_confirmation" class="label">
                    <span class="label-text font-semibold">Konfirmasi Password Baru</span>
                </label>
                <input id="password_baru_confirmation" name="password_baru_confirmation" type="password"
                    autocomplete="new-password" placeholder="Ulangi password baru"
                    class="input input-bordered w-full" required>
                @error('password_baru_confirmation')
                    <p class="mt-1 text-sm text-error">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-key"></i>
                Simpan Password
            </button>
        </form>
        </section>
    </div>
</x-layouts.app>
