<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\{Instrument, Room, User, Ward};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['name' => 'Administrator K3RS', 'email' => 'admin@rs.test',       'role' => UserRole::Admin],
            ['name' => 'Verifikator Mutu',   'email' => 'verifikator@rs.test', 'role' => UserRole::Verifikator],
            ['name' => 'Petugas Lapangan',   'email' => 'petugas@rs.test',     'role' => UserRole::Petugas],
            ['name' => 'Manajemen RS',       'email' => 'manajemen@rs.test',   'role' => UserRole::Manajemen],
        ];

        foreach ($users as $u) {
            User::firstOrCreate(
                ['email' => $u['email']],
                ['name' => $u['name'], 'password' => Hash::make('password'), 'role' => $u['role'], 'is_active' => true]
            );
        }

        $this->call(WardStandardSeeder::class);

        $ri  = Ward::where('code', 'RI')->first();
        $ok  = Ward::where('code', 'OK')->first();
        $iso = Ward::where('code', 'ISO')->first();

        if ($ri) {
            Room::firstOrCreate(['room_code' => 'RI-101'], [
                'ward_id' => $ri->id, 'name' => 'Melati 101', 'building' => 'Gedung A', 'floor' => '1',
                'length' => 5.0, 'width' => 4.0, 'height' => 2.5,
            ]);
        }
        if ($ok) {
            Room::firstOrCreate(['room_code' => 'OK-01'], [
                'ward_id' => $ok->id, 'name' => 'Kamar Operasi 1', 'building' => 'Gedung Bedah', 'floor' => '2',
                'length' => 6.0, 'width' => 6.0, 'height' => 3.0,
            ]);
        }
        if ($iso) {
            Room::firstOrCreate(['room_code' => 'ISO-01'], [
                'ward_id' => $iso->id, 'name' => 'Isolasi Tekanan Negatif 1', 'building' => 'Gedung B', 'floor' => '1',
                'length' => 4.5, 'width' => 4.0, 'height' => 2.8,
            ]);
        }

        Instrument::firstOrCreate(['serial_number' => 'LX-2026-001'], [
            'name' => 'Lux Meter Digital', 'type' => 'lux_meter', 'brand' => 'Extech',
            'certificate_no' => 'CAL-001/2026', 'calibration_date' => '2026-01-15', 'calibration_due' => '2027-01-15',
        ]);
        Instrument::firstOrCreate(['serial_number' => 'TH-2026-001'], [
            'name' => 'Thermohygrometer', 'type' => 'thermohygrometer', 'brand' => 'Testo',
            'certificate_no' => 'CAL-002/2026', 'calibration_date' => '2026-01-15', 'calibration_due' => '2027-01-15',
        ]);
        Instrument::firstOrCreate(['serial_number' => 'AF-2026-001'], [
            'name' => 'Anemometer Vane', 'type' => 'anemometer', 'brand' => 'TSI',
            'certificate_no' => 'CAL-003/2026', 'calibration_date' => '2026-01-15', 'calibration_due' => '2027-01-15',
        ]);
    }
}
