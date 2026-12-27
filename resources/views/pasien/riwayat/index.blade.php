<x-layouts.app title="Riwayat Pendaftaran Poli">
    <section class="rounded-2xl bg-base-100 p-6 shadow-sm">
        <div class="mb-6">
            <p class="text-sm font-semibold uppercase tracking-wide text-primary">Pasien</p>
            <h1 class="mt-2 text-2xl font-bold text-base-content">Riwayat Pendaftaran Poli</h1>
            <p class="mt-1 text-base-content/70">Lihat status pendaftaran dan detail pemeriksaan Anda.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th>Poli</th>
                        <th>Dokter</th>
                        <th>Jadwal</th>
                        <th>Tanggal Daftar</th>
                        <th>No. Antrian</th>
                        <th>Status Pemeriksaan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pendaftaran as $daftar)
                        @php($jadwal = $daftar->jadwalPeriksa)
                        @php($dokter = $jadwal?->dokter)
                        <tr>
                            <td>{{ $dokter?->poli?->nama_poli ?? '-' }}</td>
                            <td>{{ $dokter?->nama ?? '-' }}</td>
                            <td>
                                @if ($jadwal)
                                    {{ $jadwal->hari }}<br>
                                    {{ substr($jadwal->jam_mulai, 0, 5) }}–{{ substr($jadwal->jam_selesai, 0, 5) }}
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{ $daftar->created_at?->format('d M Y') ?? '-' }}</td>
                            <td>{{ $daftar->no_antrian }}</td>
                            <td>
                                @if ($daftar->periksas->isNotEmpty())
                                    <span class="badge badge-success badge-outline">Sudah Diperiksa</span>
                                @else
                                    <span class="badge badge-warning badge-outline">Menunggu Pemeriksaan</span>
                                @endif
                            </td>
                            <td>
                                @if ($daftar->periksas->isNotEmpty())
                                    <a href="{{ route('pasien.riwayat.show', $daftar->id) }}"
                                        class="btn btn-sm btn-primary">Detail</a>
                                @else
                                    <span class="text-base-content/50">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-base-content/60">
                                Anda belum memiliki riwayat pendaftaran poli.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-layouts.app>
