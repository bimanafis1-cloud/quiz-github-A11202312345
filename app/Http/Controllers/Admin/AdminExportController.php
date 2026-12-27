<?php

namespace App\Http\Controllers\Admin;

use App\Exports\DokterExport;
use App\Exports\ObatExport;
use App\Exports\PasienExport;
use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Facades\Excel;

class AdminExportController extends Controller
{
    public function dokterExcel()
    {
        return Excel::download(new DokterExport, 'data-dokter.xlsx');
    }

    public function dokterPdf(): Response
    {
        return $this->downloadPdf(new DokterExport, 'Data Dokter', 'data-dokter.pdf');
    }

    public function pasienExcel()
    {
        return Excel::download(new PasienExport, 'data-pasien.xlsx');
    }

    public function pasienPdf(): Response
    {
        return $this->downloadPdf(new PasienExport, 'Data Pasien', 'data-pasien.pdf');
    }

    public function obatExcel()
    {
        return Excel::download(new ObatExport, 'data-obat.xlsx');
    }

    public function obatPdf(): Response
    {
        return $this->downloadPdf(new ObatExport, 'Data Obat', 'data-obat.pdf');
    }

    private function downloadPdf(FromCollection&WithHeadings $export, string $title, string $filename): Response
    {
        return Pdf::loadView('admin.exports.pdf', [
            'title' => $title,
            'headings' => $export->headings(),
            'rows' => $export->collection()->all(),
        ])->setPaper('a4', 'landscape')->download($filename);
    }
}
