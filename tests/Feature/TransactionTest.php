<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Item;
use App\Models\ItemMutation;
use App\Models\Loan;
use App\Models\LoanItem;
use App\Models\Location;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransactionTest extends TestCase
{
    use RefreshDatabase;

    private User $laboran;

    private Category $category;

    private Location $locA;

    private Location $locB;

    protected function setUp(): void
    {
        parent::setUp();

        $this->laboran = User::factory()->create(['role' => User::ROLE_LABORAN]);
        $this->category = Category::create(['code' => 'KMP', 'name' => 'Komputer', 'is_active' => true]);
        $this->locA = Location::create(['code' => 'LAB-01', 'name' => 'Lab 1', 'is_active' => true]);
        $this->locB = Location::create(['code' => 'LAB-02', 'name' => 'Lab 2', 'is_active' => true]);
    }

    private function makeItem(string $code, string $name, string $condition = Item::CONDITION_GOOD, string $status = Item::STATUS_AVAILABLE): Item
    {
        return Item::create([
            'item_code' => $code,
            'name' => $name,
            'category_id' => $this->category->id,
            'current_location_id' => $this->locA->id,
            'condition' => $condition,
            'operational_status' => $status,
            'created_by' => $this->laboran->id,
        ]);
    }

    public function test_tc09_item_mutation_to_different_location_updates_item_and_keeps_history(): void
    {
        $item = $this->makeItem('INV-2026-0001', 'Laptop ASUS');

        $response = $this->actingAs($this->laboran)->post('/mutasi', [
            'item_id' => $item->id,
            'to_location_id' => $this->locB->id,
            'mutation_date' => now()->toDateString(),
            'reason' => 'Pindah untuk praktikum jaringan',
        ]);

        $mutation = ItemMutation::firstOrFail();
        $response->assertRedirect(route('mutations.show', $mutation));

        $this->assertSame($this->locB->id, $item->fresh()->current_location_id);
        $this->assertSame($this->locA->id, $mutation->from_location_id);
        $this->assertSame($this->locB->id, $mutation->to_location_id);
    }

    public function test_tc10_mutation_to_same_location_is_rejected(): void
    {
        $item = $this->makeItem('INV-2026-0001', 'Laptop ASUS');

        $this->actingAs($this->laboran)->post('/mutasi', [
            'item_id' => $item->id,
            'to_location_id' => $this->locA->id,
            'mutation_date' => now()->toDateString(),
            'reason' => 'Lokasi sama',
        ])->assertSessionHasErrors('to_location_id');

        $this->assertDatabaseCount('item_mutations', 0);
    }

    public function test_tc11_borrowed_or_lost_item_cannot_be_mutated(): void
    {
        $borrowedItem = $this->makeItem('INV-2026-0001', 'Laptop Pinjam');
        $lostItem = $this->makeItem('INV-2026-0002', 'Kabel Hilang', Item::CONDITION_GOOD, Item::STATUS_LOST);

        $loan = Loan::create([
            'loan_code' => 'PJM-2026-0001',
            'borrower_name' => 'Farhan Alamsyah',
            'borrower_type' => Loan::BORROWER_STUDENT,
            'loan_date' => now()->toDateString(),
            'due_date' => now()->addDays(2)->toDateString(),
            'created_by' => $this->laboran->id,
        ]);

        LoanItem::create([
            'loan_id' => $loan->id,
            'item_id' => $borrowedItem->id,
        ]);

        $this->actingAs($this->laboran)->post('/mutasi', [
            'item_id' => $borrowedItem->id,
            'to_location_id' => $this->locB->id,
            'mutation_date' => now()->toDateString(),
            'reason' => 'Coba mutasi saat dipinjam',
        ])->assertSessionHasErrors('item_id');

        $this->actingAs($this->laboran)->post('/mutasi', [
            'item_id' => $lostItem->id,
            'to_location_id' => $this->locB->id,
            'mutation_date' => now()->toDateString(),
            'reason' => 'Coba mutasi barang hilang',
        ])->assertSessionHasErrors('item_id');

        $this->assertDatabaseCount('item_mutations', 0);
    }

    public function test_tc12_tc13_tc14_tc22_loan_creation_and_rollback_rules(): void
    {
        $item1 = $this->makeItem('INV-2026-0001', 'Laptop 1');
        $item2 = $this->makeItem('INV-2026-0002', 'Laptop 2');
        $damagedItem = $this->makeItem('INV-2026-0003', 'Printer Rusak', Item::CONDITION_MINOR_DAMAGE, Item::STATUS_MAINTENANCE);

        // TC14: empty item_ids rejected
        $this->actingAs($this->laboran)->post('/peminjaman', [
            'borrower_name' => 'Galih Prakoso',
            'borrower_type' => Loan::BORROWER_STUDENT,
            'loan_date' => now()->toDateString(),
            'due_date' => now()->addDays(2)->toDateString(),
            'item_ids' => [],
        ])->assertSessionHasErrors('item_ids');

        // TC12: valid loan creation with available item1
        $this->actingAs($this->laboran)->post('/peminjaman', [
            'borrower_name' => 'Galih Prakoso',
            'borrower_type' => Loan::BORROWER_STUDENT,
            'loan_date' => now()->toDateString(),
            'due_date' => now()->addDays(2)->toDateString(),
            'item_ids' => [$item1->id],
        ])->assertRedirect();

        $this->assertDatabaseCount('loans', 1);
        $this->assertDatabaseCount('loan_items', 1);

        // TC13: borrowing already borrowed item1 fails
        $this->actingAs($this->laboran)->post('/peminjaman', [
            'borrower_name' => 'Mutia Rahmawati',
            'borrower_type' => Loan::BORROWER_LECTURER,
            'loan_date' => now()->toDateString(),
            'due_date' => now()->addDays(2)->toDateString(),
            'item_ids' => [$item1->id],
        ])->assertSessionHasErrors('item_ids');

        // TC22: multi-item transaction where item2 is valid but damagedItem is invalid rolls back atomically
        $this->actingAs($this->laboran)->post('/peminjaman', [
            'borrower_name' => 'Nadia Kusumawardhani',
            'borrower_type' => Loan::BORROWER_STUDENT,
            'loan_date' => now()->toDateString(),
            'due_date' => now()->addDays(2)->toDateString(),
            'item_ids' => [$item2->id, $damagedItem->id],
        ])->assertSessionHasErrors('item_ids');

        // Confirm no partial loan header or item2 loan_item was persisted
        $this->assertDatabaseCount('loans', 1);
        $this->assertDatabaseCount('loan_items', 1);
        $this->assertTrue($item2->fresh()->isBorrowable());
    }

    public function test_tc15_tc16_tc17_partial_and_full_returns_with_condition_updates(): void
    {
        $item1 = $this->makeItem('INV-2026-0001', 'Laptop 1');
        $item2 = $this->makeItem('INV-2026-0002', 'Proyektor 2');

        $this->actingAs($this->laboran)->post('/peminjaman', [
            'borrower_name' => 'Farhan Alamsyah',
            'borrower_type' => Loan::BORROWER_STUDENT,
            'loan_date' => now()->subDays(2)->toDateString(),
            'due_date' => now()->addDays(2)->toDateString(),
            'item_ids' => [$item1->id, $item2->id],
        ]);

        $loan = Loan::with('loanItems')->firstOrFail();
        $li1 = $loan->loanItems->firstWhere('item_id', $item1->id);
        $li2 = $loan->loanItems->firstWhere('item_id', $item2->id);

        // TC15: Partial return of item1 in good condition
        $this->actingAs($this->laboran)->post(route('returns.store', $loan), [
            'return_date' => now()->toDateString(),
            'items' => [
                $li1->id => [
                    'selected' => '1',
                    'return_condition' => Item::CONDITION_GOOD,
                    'return_notes' => 'Normal',
                ],
            ],
        ])->assertRedirect(route('loans.show', $loan));

        $loan->refresh();
        $this->assertSame(Loan::STATUS_PARTIAL, $loan->computedStatus());
        $this->assertTrue($li1->fresh()->isReturned());
        $this->assertFalse($li2->fresh()->isReturned());
        $this->assertTrue($item1->fresh()->isBorrowable());

        // Second return attempt on already returned li1 is rejected
        $this->actingAs($this->laboran)->post(route('returns.store', $loan), [
            'return_date' => now()->toDateString(),
            'items' => [
                $li1->id => [
                    'selected' => '1',
                    'return_condition' => Item::CONDITION_GOOD,
                ],
            ],
        ])->assertSessionHasErrors('items');

        // TC16 & TC17: Return item2 damaged -> item2 becomes maintenance & loan becomes completed
        $this->actingAs($this->laboran)->post(route('returns.store', $loan), [
            'return_date' => now()->toDateString(),
            'items' => [
                $li2->id => [
                    'selected' => '1',
                    'return_condition' => Item::CONDITION_MINOR_DAMAGE,
                    'return_notes' => 'Lensa redup',
                ],
            ],
        ])->assertRedirect(route('loans.show', $loan));

        $loan->refresh();
        $item2->refresh();

        $this->assertSame(Loan::STATUS_COMPLETED, $loan->computedStatus());
        $this->assertSame(Item::CONDITION_MINOR_DAMAGE, $item2->condition);
        $this->assertSame(Item::STATUS_MAINTENANCE, $item2->operational_status);
        $this->assertFalse($item2->isBorrowable());
    }

    public function test_tc18_overdue_loan_status_is_computed_automatically(): void
    {
        $item = $this->makeItem('INV-2026-0001', 'Keyboard Logitech');

        $loan = Loan::create([
            'loan_code' => 'PJM-2026-0099',
            'borrower_name' => 'Nadia Kusumawardhani',
            'borrower_type' => Loan::BORROWER_STUDENT,
            'loan_date' => now()->subDays(5)->toDateString(),
            'due_date' => now()->subDay()->toDateString(),
            'created_by' => $this->laboran->id,
        ]);

        LoanItem::create([
            'loan_id' => $loan->id,
            'item_id' => $item->id,
        ]);

        $this->assertSame(Loan::STATUS_OVERDUE, $loan->computedStatus());
        $this->assertSame('Terlambat', $loan->statusLabel());

        $this->actingAs($this->laboran)->get(route('loans.show', $loan))
            ->assertOk()
            ->assertSee('Terlambat');
    }
}
