<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    public function run(): void
    {
        $locations = [
            ['code' => 'LAB-01', 'name' => 'Lab Komputer 1', 'building' => 'Gedung A', 'room' => 'A-201', 'description' => 'Laboratorium komputasi dasar dan pemrograman.'],
            ['code' => 'LAB-02', 'name' => 'Lab Komputer 2', 'building' => 'Gedung A', 'room' => 'A-202', 'description' => 'Laboratorium rekayasa perangkat lunak dan basis data.'],
            ['code' => 'LAB-03', 'name' => 'Lab Jaringan', 'building' => 'Gedung B', 'room' => 'B-301', 'description' => 'Laboratorium jaringan komputer dan keamanan siber.'],
            ['code' => 'RKA-01', 'name' => 'Ruang Kelas A', 'building' => 'Gedung A', 'room' => 'A-101', 'description' => 'Ruang perkuliahan reguler dengan perangkat multimedia.'],
            ['code' => 'RSM-01', 'name' => 'Ruang Seminar', 'building' => 'Gedung C', 'room' => 'C-105', 'description' => 'Ruang seminar dan sidang tugas akhir.'],
            ['code' => 'GDG-01', 'name' => 'Gudang Inventaris', 'building' => 'Gedung A', 'room' => 'A-001', 'description' => 'Ruang penyimpanan stok dan barang dalam perbaikan.'],
        ];

        foreach ($locations as $location) {
            Location::updateOrCreate(
                ['code' => $location['code']],
                [
                    'name' => $location['name'],
                    'building' => $location['building'],
                    'room' => $location['room'],
                    'description' => $location['description'],
                    'is_active' => true,
                ]
            );
        }
    }
}
