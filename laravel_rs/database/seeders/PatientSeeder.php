<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PatientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'name' => 'Asep Kurniawan',
                'hospital_id' => 1,
                'address' => 'jalan A No. 123, Bandung',
                'phone' => '123-456-7890',
            ],
            [
                'name' => 'Budi Santoso',
                'hospital_id' => 2,
                'address' => 'jalan B No. 456, Jakarta',
                'phone' => '234-567-8901',
            ],
            [
                'name' => 'Citra Dewi',
                'hospital_id' => 3,
                'address' => 'jalan C No. 789, Surabaya',
                'phone' => '345-678-9012',
            ],
            [
                'name' => 'Dewi Lestari',
                'hospital_id' => 1,
                'address' => 'jalan D No. 101, Bandung',
                'phone' => '456-789-0123',
            ],
            [
                'name' => 'Eka Prasetya',
                'hospital_id' => 2,
                'address' => 'jalan E No. 202, Jakarta',
                'phone' => '567-890-1234',
            ],
            [
                'name' => 'Fajar Nugroho',
                'hospital_id' => 3,
                'address' => 'jalan F No. 303, Surabaya',
                'phone' => '678-901-2345',
            ],
        ];

        foreach ($data as $patient) {
            \App\Models\Patient::firstOrCreate($patient);
        }
    }
}
