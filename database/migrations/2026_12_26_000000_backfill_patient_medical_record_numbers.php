<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $patients = DB::table('users')
            ->where('role', 'pasien')
            ->where(function ($query): void {
                $query->whereNull('no_rm')->orWhere('no_rm', '');
            })
            ->orderBy('id')
            ->get(['id', 'created_at']);

        foreach ($patients as $patient) {
            $month = $patient->created_at
                ? Carbon::parse($patient->created_at)->format('Ym')
                : now()->format('Ym');
            $noRm = $month . '-' . str_pad((string) $patient->id, 6, '0', STR_PAD_LEFT);

            DB::table('users')
                ->where('id', $patient->id)
                ->where(function ($query): void {
                    $query->whereNull('no_rm')->orWhere('no_rm', '');
                })
                ->update(['no_rm' => $noRm]);
        }
    }

    public function down(): void
    {
        // Existing record numbers are preserved when rolling back this data migration.
    }
};