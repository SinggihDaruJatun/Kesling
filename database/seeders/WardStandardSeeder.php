<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\{User, Ward};
use Illuminate\Database\Seeder;

// CATATAN: nilai di bawah dipindahkan dari dokumen v1. Kolom tekanan adalah contoh umum dan
// BELUM berasal dari dokumen v1. Cocokkan semuanya dengan lampiran resmi sebelum produksi.
class WardStandardSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', UserRole::Admin)->firstOrFail();
        $ref = 'Nilai awal v1 - verifikasi terhadap Permenkes No. 2 Tahun 2023';

        $defaults = [
            ['RI',  'Bangsal Rawat Inap', [100, 200, 22, 24, 40, 60, 45, 6,  null, null, null]],
            ['ISO', 'Ruang Isolasi',      [100, 200, 22, 24, 40, 60, 45, 12, null, null, -2.5]],
            ['OK',  'Ruang Operasi (OK)', [300, 500, 19, 24, 40, 60, 45, 15, 25,   2.5,  null]],
            ['ICU', 'ICU / NICU',         [200, 300, 22, 23, 40, 60, 45, 6,  12,   null, null]],
        ];

        foreach ($defaults as [$code, $name, $v]) {
            $ward = Ward::firstOrCreate(['code' => $code], ['name' => $name]);
            $ward->standards()->firstOrCreate(['effective_from' => '2026-01-01'], [
                'min_lux'         => $v[0], 'max_lux'         => $v[1],
                'min_temp'        => $v[2], 'max_temp'        => $v[3],
                'min_humidity'    => $v[4], 'max_humidity'    => $v[5],
                'max_noise'       => $v[6],
                'min_ach'         => $v[7], 'max_ach'         => $v[8],
                'min_pressure_pa' => $v[9], 'max_pressure_pa' => $v[10],
                'reference'       => $ref,  'created_by'      => $admin->id,
            ]);
        }
    }
}
