<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Item;
use App\Models\Location;
use App\Models\User;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        $adminId = User::where('email', 'admin@inventaris.test')->value('id');
        $categories = Category::pluck('id', 'code');
        $locations = Location::pluck('id', 'code');

        $items = [
            [
                'item_code' => 'INV-2026-0001',
                'name' => 'Laptop ASUS Vivobook 14',
                'category_code' => 'KMP',
                'location_code' => 'LAB-01',
                'brand' => 'ASUS',
                'model' => 'Vivobook A1404',
                'serial_number' => 'SN-ASUS-2026-001',
                'acquisition_date' => '2025-09-10',
                'acquisition_source' => 'Pengadaan Fakultas Teknik',
                'acquisition_cost' => 9250000,
                'condition' => Item::CONDITION_GOOD,
                'operational_status' => Item::STATUS_AVAILABLE,
                'description' => 'Laptop praktikum pemrograman web dan basis data.',
            ],
            [
                'item_code' => 'INV-2026-0002',
                'name' => 'Proyektor Epson EB-X500',
                'category_code' => 'PRY',
                'location_code' => 'RKA-01',
                'brand' => 'Epson',
                'model' => 'EB-X500',
                'serial_number' => 'SN-EPS-2026-002',
                'acquisition_date' => '2025-08-15',
                'acquisition_source' => 'Pengadaan Sarana Kampus',
                'acquisition_cost' => 6400000,
                'condition' => Item::CONDITION_GOOD,
                'operational_status' => Item::STATUS_AVAILABLE,
                'description' => 'Proyektor XGA 3600 lumens untuk ruang perkuliahan.',
            ],
            [
                'item_code' => 'INV-2026-0003',
                'name' => 'Mouse Logitech M331 Silent',
                'category_code' => 'AKS',
                'location_code' => 'LAB-02',
                'brand' => 'Logitech',
                'model' => 'M331',
                'serial_number' => 'SN-LOG-2026-003',
                'acquisition_date' => '2025-10-01',
                'acquisition_source' => 'Pengadaan Lab Komputer',
                'acquisition_cost' => 245000,
                'condition' => Item::CONDITION_GOOD,
                'operational_status' => Item::STATUS_AVAILABLE,
                'description' => 'Mouse wireless untuk unit praktikum.',
            ],
            [
                'item_code' => 'INV-2026-0004',
                'name' => 'Router Mikrotik RB951Ui-2HnD',
                'category_code' => 'JAR',
                'location_code' => 'LAB-03',
                'brand' => 'Mikrotik',
                'model' => 'RB951Ui-2HnD',
                'serial_number' => 'SN-MKT-2026-004',
                'acquisition_date' => '2025-07-20',
                'acquisition_source' => 'Hibah Lab Jaringan',
                'acquisition_cost' => 1150000,
                'condition' => Item::CONDITION_GOOD,
                'operational_status' => Item::STATUS_AVAILABLE,
                'description' => 'Router praktikum routing dan firewall.',
            ],
            [
                'item_code' => 'INV-2026-0005',
                'name' => 'Printer HP LaserJet 107a',
                'category_code' => 'PRT',
                'location_code' => 'LAB-01',
                'brand' => 'HP',
                'model' => 'LaserJet 107a',
                'serial_number' => 'SN-HP-2026-005',
                'acquisition_date' => '2024-11-12',
                'acquisition_source' => 'Pengadaan Rutin',
                'acquisition_cost' => 1850000,
                'condition' => Item::CONDITION_MINOR_DAMAGE,
                'operational_status' => Item::STATUS_MAINTENANCE,
                'description' => 'Paper tray perlu kalibrasi dan penggantian roller.',
            ],
            [
                'item_code' => 'INV-2026-0006',
                'name' => 'Monitor Samsung 24 Inch',
                'category_code' => 'PRY',
                'location_code' => 'LAB-02',
                'brand' => 'Samsung',
                'model' => 'LS24R350',
                'serial_number' => 'SN-SAM-2026-006',
                'acquisition_date' => '2025-05-04',
                'acquisition_source' => 'Pengadaan Fakultas Teknik',
                'acquisition_cost' => 1750000,
                'condition' => Item::CONDITION_GOOD,
                'operational_status' => Item::STATUS_AVAILABLE,
                'description' => 'Monitor IPS Full HD workstation lab.',
            ],
            [
                'item_code' => 'INV-2026-0007',
                'name' => 'Oscilloscope Digital Rigol DS1054Z',
                'category_code' => 'PRK',
                'location_code' => 'GDG-01',
                'brand' => 'Rigol',
                'model' => 'DS1054Z',
                'serial_number' => 'SN-RIG-2026-007',
                'acquisition_date' => '2023-03-18',
                'acquisition_source' => 'Pengadaan Laboratorium',
                'acquisition_cost' => 6200000,
                'condition' => Item::CONDITION_MAJOR_DAMAGE,
                'operational_status' => Item::STATUS_MAINTENANCE,
                'description' => 'Menunggu penggantian modul catu daya internal.',
            ],
            [
                'item_code' => 'INV-2026-0008',
                'name' => 'Kabel HDMI 5 Meter',
                'category_code' => 'AKS',
                'location_code' => 'RSM-01',
                'brand' => 'Vention',
                'model' => 'AANBJ',
                'serial_number' => null,
                'acquisition_date' => '2024-02-01',
                'acquisition_source' => 'Pengadaan Lab',
                'acquisition_cost' => 135000,
                'condition' => Item::CONDITION_GOOD,
                'operational_status' => Item::STATUS_LOST,
                'description' => 'Hilang setelah kegiatan seminar semester lalu.',
            ],
            [
                'item_code' => 'INV-2026-0009',
                'name' => 'Keyboard Logitech K120',
                'category_code' => 'AKS',
                'location_code' => 'LAB-01',
                'brand' => 'Logitech',
                'model' => 'K120',
                'serial_number' => 'SN-LOG-2026-009',
                'acquisition_date' => '2025-10-05',
                'acquisition_source' => 'Pengadaan Lab Komputer',
                'acquisition_cost' => 165000,
                'condition' => Item::CONDITION_GOOD,
                'operational_status' => Item::STATUS_AVAILABLE,
                'description' => 'Keyboard USB standar laboratorium.',
            ],
            [
                'item_code' => 'INV-2026-0010',
                'name' => 'Switch Cisco Catalyst 2960',
                'category_code' => 'JAR',
                'location_code' => 'LAB-03',
                'brand' => 'Cisco',
                'model' => 'Catalyst 2960-24TC',
                'serial_number' => 'SN-CSC-2026-010',
                'acquisition_date' => '2025-06-14',
                'acquisition_source' => 'Pengadaan Lab Jaringan',
                'acquisition_cost' => 4500000,
                'condition' => Item::CONDITION_GOOD,
                'operational_status' => Item::STATUS_AVAILABLE,
                'description' => 'Managed switch 24 port untuk praktikum VLAN dan trunking.',
            ],
        ];

        foreach ($items as $item) {
            Item::updateOrCreate(
                ['item_code' => $item['item_code']],
                [
                    'name' => $item['name'],
                    'category_id' => $categories[$item['category_code']],
                    'current_location_id' => $locations[$item['location_code']],
                    'brand' => $item['brand'],
                    'model' => $item['model'],
                    'serial_number' => $item['serial_number'],
                    'acquisition_date' => $item['acquisition_date'],
                    'acquisition_source' => $item['acquisition_source'],
                    'acquisition_cost' => $item['acquisition_cost'],
                    'condition' => $item['condition'],
                    'operational_status' => $item['operational_status'],
                    'description' => $item['description'],
                    'created_by' => $adminId,
                    'updated_by' => $adminId,
                ]
            );
        }
    }
}
