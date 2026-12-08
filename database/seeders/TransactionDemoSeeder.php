<?php

namespace Database\Seeders;

use App\Models\Item;
use App\Models\ItemMutation;
use App\Models\Loan;
use App\Models\LoanItem;
use App\Models\Location;
use App\Models\User;
use Illuminate\Database\Seeder;

class TransactionDemoSeeder extends Seeder
{
    public function run(): void
    {
        $adminId = User::where('email', 'admin@inventaris.test')->value('id');
        $laboranId = User::where('email', 'laboran@inventaris.test')->value('id') ?? $adminId;

        $items = Item::pluck('id', 'item_code');
        $locations = Location::pluck('id', 'code');

        if ($items->isEmpty() || $locations->isEmpty() || ! $laboranId) {
            return;
        }

        // 1. Sample Item Mutations (idempotent)
        ItemMutation::updateOrCreate(
            ['mutation_code' => 'MUT-2026-0001'],
            [
                'item_id' => $items['INV-2026-0006'],
                'from_location_id' => $locations['GDG-01'],
                'to_location_id' => $locations['LAB-02'],
                'mutation_date' => now()->subDays(10)->toDateString(),
                'reason' => 'Penambahan unit workstation praktikum basis data',
                'notes' => 'Unit sudah diperiksa dan berfungsi baik.',
                'created_by' => $laboranId,
            ]
        );

        ItemMutation::updateOrCreate(
            ['mutation_code' => 'MUT-2026-0002'],
            [
                'item_id' => $items['INV-2026-0004'],
                'from_location_id' => $locations['GDG-01'],
                'to_location_id' => $locations['LAB-03'],
                'mutation_date' => now()->subDays(7)->toDateString(),
                'reason' => 'Persiapan praktikum jaringan komputer semester berjalan',
                'notes' => null,
                'created_by' => $adminId,
            ]
        );

        // 2. Completed Loan
        $completedLoan = Loan::updateOrCreate(
            ['loan_code' => 'PJM-2026-0001'],
            [
                'borrower_name' => 'Nadia Kusumawardhani',
                'borrower_type' => Loan::BORROWER_STUDENT,
                'borrower_identifier' => '221011400123',
                'borrower_phone' => '081234567801',
                'borrower_unit' => 'Teknik Informatika',
                'loan_date' => now()->subDays(8)->toDateString(),
                'due_date' => now()->subDays(5)->toDateString(),
                'notes' => 'Peminjaman perangkat pendukung seminar kelas',
                'created_by' => $laboranId,
            ]
        );

        LoanItem::updateOrCreate(
            ['loan_id' => $completedLoan->id, 'item_id' => $items['INV-2026-0009']],
            [
                'returned_at' => now()->subDays(5),
                'return_condition' => Item::CONDITION_GOOD,
                'return_notes' => 'Kembali lengkap dan bersih.',
                'returned_by' => $laboranId,
            ]
        );

        // 3. Overdue Loan (for Dashboard overdue table & Overdue Report demo)
        $overdueLoan = Loan::updateOrCreate(
            ['loan_code' => 'PJM-2026-0002'],
            [
                'borrower_name' => 'Farhan Alamsyah',
                'borrower_type' => Loan::BORROWER_STUDENT,
                'borrower_identifier' => '221011400456',
                'borrower_phone' => '081298765432',
                'borrower_unit' => 'Teknik Informatika',
                'loan_date' => now()->subDays(6)->toDateString(),
                'due_date' => now()->subDays(2)->toDateString(),
                'notes' => 'Presentasi tugas kelompok Ruang A-101',
                'created_by' => $laboranId,
            ]
        );

        LoanItem::updateOrCreate(
            ['loan_id' => $overdueLoan->id, 'item_id' => $items['INV-2026-0002']],
            [
                'returned_at' => null,
                'return_condition' => null,
                'return_notes' => null,
                'returned_by' => null,
            ]
        );

        // 4. Active Loan
        $activeLoan = Loan::updateOrCreate(
            ['loan_code' => 'PJM-2026-0003'],
            [
                'borrower_name' => 'Eko Yudhistira, M.Kom',
                'borrower_type' => Loan::BORROWER_LECTURER,
                'borrower_identifier' => '0412058801',
                'borrower_phone' => '081355501122',
                'borrower_unit' => 'Program Studi Teknik Informatika',
                'loan_date' => now()->toDateString(),
                'due_date' => now()->addDays(3)->toDateString(),
                'notes' => 'Workshop pemrograman web di Lab 2',
                'created_by' => $adminId,
            ]
        );

        LoanItem::updateOrCreate(
            ['loan_id' => $activeLoan->id, 'item_id' => $items['INV-2026-0003']],
            [
                'returned_at' => null,
                'return_condition' => null,
                'return_notes' => null,
                'returned_by' => null,
            ]
        );
    }
}
