<?php

namespace App\Exports;

use App\Models\User;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PasienExport implements FromCollection, WithHeadings
{
    public function collection(): Collection
    {
        return User::query()
            ->where('role', 'pasien')
            ->orderBy('nama')
            ->get()
            ->map(fn (User $pasien) => [
                $pasien->nama,
                $pasien->no_rm ?? '-',
                $pasien->email,
                $pasien->no_ktp ?? '-',
                $pasien->no_hp ?? '-',
                $pasien->alamat ?? '-',
            ]);
    }

    public function headings(): array
    {
        return ['Nama Pasien', 'No. Rekam Medis', 'Email', 'No. KTP', 'No. HP', 'Alamat'];
    }
}
