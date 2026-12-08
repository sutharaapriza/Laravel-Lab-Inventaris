<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['code' => 'KMP', 'name' => 'Komputer & Laptop', 'description' => 'Perangkat komputer desktop, laptop, dan unit CPU laboratorium.'],
            ['code' => 'PRY', 'name' => 'Proyektor & Display', 'description' => 'Proyektor kelas, monitor, dan perangkat tampilan visual.'],
            ['code' => 'JAR', 'name' => 'Peralatan Jaringan', 'description' => 'Router, switch, access point, dan perangkat jaringan praktikum.'],
            ['code' => 'AKS', 'name' => 'Aksesoris & Periferal', 'description' => 'Mouse, keyboard, kabel HDMI, adaptor, dan perangkat pendukung.'],
            ['code' => 'PRT', 'name' => 'Printer & Scanner', 'description' => 'Perangkat cetak dan pemindai dokumen laboratorium atau tata usaha.'],
            ['code' => 'FRN', 'name' => 'Furniture', 'description' => 'Meja laboratorium, kursi praktikum, lemari arsip, dan meja lipat.'],
            ['code' => 'PRK', 'name' => 'Alat Praktikum', 'description' => 'Peralatan praktikum elektronika, mikrokontroler, dan alat ukur.'],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['code' => $category['code']],
                [
                    'name' => $category['name'],
                    'description' => $category['description'],
                    'is_active' => true,
                ]
            );
        }
    }
}
