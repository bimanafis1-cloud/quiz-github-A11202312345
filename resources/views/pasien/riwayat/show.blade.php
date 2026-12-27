<x-layouts.app title="Detail Pemeriksaan">
    @php($periksa = $daftarPoli->periksas->first())
    @php($jadwal = $daftarPoli->jadwalPeriksa)

    <section class="rounded-2xl bg-base-100 p-6 shadow-sm">
        <div class="mb-6 flex items-center gap-3">
            <a href="{{ route('pasien.riwayat.index') }}" class="btn btn-ghost btn-sm"
                aria-label="Kembali ke riwayat pendaftaran">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div>
                <p class="text-sm font-semibold uppercase tracking-wide text-primary">Pasien</p>
                <h1 class="mt-1 text-2xl font-bold text-base-content">Detail Pemeriksaan</h1>
            </div>
        </div>

        <div class="mb-6 grid gap-3 rounded-xl bg-base-200 p-4 sm:grid-cols-2">
            <p><span class="font-semibold">Poli:</span> {{ $jadwal?->dokter?->poli?->nama_poli ?? '-' }}</p>
            <p><span class="font-semibold">Dokter:</span> {{ $jadwal?->dokter?->nama ?? '-' }}</p>
            <p><span class="font-semibold">Jadwal:</span>
                {{ $jadwal?->hari ?? '-' }}
                @if ($jadwal)
                    {{ substr($jadwal->jam_mulai, 0, 5) }}–{{ substr($jadwal->jam_selesai, 0, 5) }}
                @endif
            </p>
            <p><span class="font-semibold">Tanggal pemeriksaan:</span> {{ $periksa->tgl_periksa?->format('d M Y H:i') ?? '-' }}</p>
            <p><span class="font-semibold">No. Antrian:</span> {{ $daftarPoli->no_antrian }}</p>
        </div>

        <div class="mb-6">
            <h2 class="mb-2 text-lg font-semibold">Catatan Dokter</h2>
            <p class="rounded-xl bg-base-200 p-4 whitespace-pre-line">{{ $periksa->catatan ?: 'Tidak ada catatan.' }}</p>
        </div>

        <div class="mb-6">
            <h2 class="mb-2 text-lg font-semibold">Daftar Obat</h2>
            <div class="overflow-x-auto">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Nama Obat</th>
                            <th>Kemasan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($periksa->detailPeriksas as $detail)
                            <tr>
                                <td>{{ $detail->obat?->nama_obat ?? 'Obat tidak tersedia' }}</td>
                                <td>{{ $detail->obat?->kemasan ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="text-center text-base-content/60">Tidak ada obat yang diresepkan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="rounded-xl bg-primary/10 p-4 text-right text-lg font-bold">
            Total biaya: Rp {{ number_format($periksa->biaya_periksa, 0, ',', '.') }}
        </div>
    </section>
</x-layouts.app>
