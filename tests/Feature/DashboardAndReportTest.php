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

class DashboardAndReportTest extends TestCase
{
    use RefreshDatabase;

    private User $laboran;

    private Category $catComputers;

    private Category $catAudio;

    private Location $lab1;

    private Location $lab2;

    protected function setUp(): void
    {
        parent::setUp();

        $this->laboran = User::factory()->create(['role' => User::ROLE_LABORAN]);
        $this->catComputers = Category::create(['code' => 'KMP', 'name' => 'Komputer', 'is_active' => true]);
        $this->catAudio = Category::create(['code' => 'AUD', 'name' => 'Audio Visual', 'is_active' => true]);
        $this->lab1 = Location::create(['code' => 'LAB-01', 'name' => 'Lab Komputer 1', 'is_active' => true]);
        $this->lab2 = Location::create(['code' => 'LAB-02', 'name' => 'Lab Multimedia', 'is_active' => true]);
    }

    public function test_dashboard_displays_real_database_summary_and_overdue_loans(): void
    {
        $itemAvailable = Item::create([
            'item_code' => 'INV-2026-0001',
            'name' => 'PC Workstation',
            'category_id' => $this->catComputers->id,
            'current_location_id' => $this->lab1->id,
            'condition' => Item::CONDITION_GOOD,
            'operational_status' => Item::STATUS_AVAILABLE,
            'acquisition_cost' => 10000000,
        ]);

        $itemDamaged = Item::create([
            'item_code' => 'INV-2026-0002',
            'name' => 'Proyektor Rusak',
            'category_id' => $this->catAudio->id,
            'current_location_id' => $this->lab2->id,
            'condition' => Item::CONDITION_MINOR_DAMAGE,
            'operational_status' => Item::STATUS_MAINTENANCE,
        ]);

        $itemBorrowed = Item::create([
            'item_code' => 'INV-2026-0003',
            'name' => 'Laptop Pinjam',
            'category_id' => $this->catComputers->id,
            'current_location_id' => $this->lab1->id,
            'condition' => Item::CONDITION_GOOD,
            'operational_status' => Item::STATUS_AVAILABLE,
        ]);

        $overdueLoan = Loan::create([
            'loan_code' => 'PJM-2026-0001',
            'borrower_name' => 'Farhan Alamsyah',
            'borrower_type' => Loan::BORROWER_STUDENT,
            'loan_date' => now()->subDays(5)->toDateString(),
            'due_date' => now()->subDay()->toDateString(),
            'created_by' => $this->laboran->id,
        ]);

        LoanItem::create([
            'loan_id' => $overdueLoan->id,
            'item_id' => $itemBorrowed->id,
        ]);

        $response = $this->actingAs($this->laboran)->get(route('dashboard'));

        $response->assertOk()
            ->assertSee('PC Workstation')
            ->assertSee('Proyektor Rusak')
            ->assertSee('PJM-2026-0001')
            ->assertSee('Farhan Alamsyah')
            ->assertViewHas('totalItems', 3)
            ->assertViewHas('availableItems', 1)
            ->assertViewHas('borrowedItems', 1)
            ->assertViewHas('maintenanceItems', 1)
            ->assertViewHas('overdueLoansCount', 1);
    }

    public function test_tc19_all_reports_apply_filters_consistently_and_export_csv(): void
    {
        $item1 = Item::create([
            'item_code' => 'INV-2026-0001',
            'name' => 'Laptop ASUS',
            'category_id' => $this->catComputers->id,
            'current_location_id' => $this->lab1->id,
            'condition' => Item::CONDITION_GOOD,
            'operational_status' => Item::STATUS_AVAILABLE,
            'acquisition_cost' => 8000000,
        ]);

        $item2 = Item::create([
            'item_code' => 'INV-2026-0002',
            'name' => 'Speaker Lab',
            'category_id' => $this->catAudio->id,
            'current_location_id' => $this->lab2->id,
            'condition' => Item::CONDITION_MAJOR_DAMAGE,
            'operational_status' => Item::STATUS_MAINTENANCE,
            'acquisition_cost' => 2000000,
        ]);

        ItemMutation::create([
            'mutation_code' => 'MUT-2026-0001',
            'item_id' => $item1->id,
            'from_location_id' => $this->lab2->id,
            'to_location_id' => $this->lab1->id,
            'mutation_date' => now()->toDateString(),
            'reason' => 'Penempatan awal',
            'created_by' => $this->laboran->id,
        ]);

        $loan = Loan::create([
            'loan_code' => 'PJM-2026-0010',
            'borrower_name' => 'Eko Yudhistira',
            'borrower_type' => Loan::BORROWER_LECTURER,
            'loan_date' => now()->subDays(4)->toDateString(),
            'due_date' => now()->subDay()->toDateString(),
            'created_by' => $this->laboran->id,
        ]);

        LoanItem::create([
            'loan_id' => $loan->id,
            'item_id' => $item1->id,
        ]);

        // 1. Inventory report filtered by category
        $this->actingAs($this->laboran)
            ->get(route('reports.index', ['category_id' => $this->catComputers->id]))
            ->assertOk()
            ->assertSee('Laptop ASUS')
            ->assertDontSee('Speaker Lab')
            ->assertViewHas('summary', fn ($s) => $s['total'] === 1 && (int) $s['total_value'] === 8000000);

        // 2. Location report
        $this->actingAs($this->laboran)
            ->get(route('reports.by-location', ['location_id' => $this->lab1->id]))
            ->assertOk()
            ->assertSee('Lab Komputer 1')
            ->assertSee('Laptop ASUS');

        // 3. Category report
        $this->actingAs($this->laboran)
            ->get(route('reports.by-category', ['category_id' => $this->catAudio->id]))
            ->assertOk()
            ->assertSee('Audio Visual')
            ->assertSee('Speaker Lab');

        // 4. Condition report filtered by major_damage
        $this->actingAs($this->laboran)
            ->get(route('reports.condition', ['condition' => Item::CONDITION_MAJOR_DAMAGE]))
            ->assertOk()
            ->assertSee('Speaker Lab')
            ->assertDontSee('Laptop ASUS');

        // 5. Mutation report
        $this->actingAs($this->laboran)
            ->get(route('reports.mutations', ['to_location_id' => $this->lab1->id]))
            ->assertOk()
            ->assertSee('MUT-2026-0001')
            ->assertSee('Penempatan awal');

        // 6. Loans report
        $this->actingAs($this->laboran)
            ->get(route('reports.loans', ['borrower_type' => Loan::BORROWER_LECTURER]))
            ->assertOk()
            ->assertSee('PJM-2026-0010')
            ->assertSee('Eko Yudhistira');

        // 7. Overdue report
        $this->actingAs($this->laboran)
            ->get(route('reports.overdue'))
            ->assertOk()
            ->assertSee('PJM-2026-0010')
            ->assertSee('Eko Yudhistira');

        // 8. CSV export for all report types
        foreach (['inventory', 'by-location', 'by-category', 'condition', 'mutations', 'loans', 'overdue'] as $type) {
            $csvResponse = $this->actingAs($this->laboran)->get(route('reports.export', ['type' => $type]));
            $csvResponse->assertOk();
            $this->assertStringContainsString('text/csv', (string) $csvResponse->headers->get('content-type'));
        }
    }
}
