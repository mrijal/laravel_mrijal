<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class HospitalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'name' => 'Hospital A',
                'address' => 'Jalan A, Bandung',
                'email' => 'info@hospitala.com',
                'phone' => '021-123456'
            ],
            [
                'name' => 'Hospital B',
                'address' => 'Jalan B, Jakarta',
                'email' => 'info@hospitalb.com',
                'phone' => '021-654321'
            ],
            [
                'name' => 'Hospital C',
                'address' => 'Jalan C, Surabaya',
                'email' => 'info@hospitalc.com',
                'phone' => '031-987654'
            ],
        ];

        foreach ($data as $hospital) {
            \App\Models\Hospital::firstOrCreate($hospital);
        }
    }
}
