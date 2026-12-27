<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use Illuminate\Support\Facades\Auth;

class RiwayatPendaftaranController extends Controller
{
    public function index()
    {
        $pendaftaran = DaftarPoli::query()
            ->with(['jadwalPeriksa.dokter.poli', 'periksas'])
            ->where('id_pasien', Auth::id())
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        return view('pasien.riwayat.index', compact('pendaftaran'));
    }

    public function show(string $id)
    {
        $daftarPoli = DaftarPoli::query()
            ->with(['jadwalPeriksa.dokter.poli', 'periksas.detailPeriksas.obat'])
            ->whereKey($id)
            ->where('id_pasien', Auth::id())
            ->whereHas('periksas')
            ->firstOrFail();

        return view('pasien.riwayat.show', compact('daftarPoli'));
    }
}
