<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Item;
use App\Models\Loan;
use App\Models\LoanItem;
use App\Models\Location;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MasterDataTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_crud_category_and_laboran_is_restricted_to_view(): void
    {
        $admin = User::factory()->admin()->create();
        $laboran = User::factory()->create(['role' => User::ROLE_LABORAN]);

        // Admin creates category
        $this->actingAs($admin)->post('/kategori', [
            'code' => 'ELK',
            'name' => 'Elektronik',
            'description' => 'Barang elektronik lab',
            'is_active' => '1',
        ])->assertRedirect('/kategori');

        $category = Category::where('code', 'ELK')->firstOrFail();

        // Duplicate code/name rejected
        $this->actingAs($admin)->post('/kategori', [
            'code' => 'ELK',
            'name' => 'Elektronik',
        ])->assertSessionHasErrors(['code', 'name']);

        // Laboran can view index, but gets 403 on write routes
        $this->actingAs($laboran)->get('/kategori')->assertOk()->assertSee('Elektronik');
        $this->actingAs($laboran)->get('/kategori/tambah')->assertForbidden();
        $this->actingAs($laboran)->post('/kategori', ['code' => 'XYZ', 'name' => 'Test'])->assertForbidden();
        $this->actingAs($laboran)->patch("/kategori/{$category->id}/status")->assertForbidden();
    }

    public function test_admin_can_crud_location_and_laboran_is_restricted_to_view(): void
    {
        $admin = User::factory()->admin()->create();
        $laboran = User::factory()->create(['role' => User::ROLE_LABORAN]);

        $this->actingAs($admin)->post('/lokasi', [
            'code' => 'LAB-99',
            'name' => 'Lab Riset',
            'building' => 'Gedung D',
            'room' => 'D-101',
            'is_active' => '1',
        ])->assertRedirect('/lokasi');

        $location = Location::where('code', 'LAB-99')->firstOrFail();

        $this->actingAs($laboran)->get('/lokasi')->assertOk()->assertSee('Lab Riset');
        $this->actingAs($laboran)->get('/lokasi/tambah')->assertForbidden();
        $this->actingAs($laboran)->patch("/lokasi/{$location->id}/status")->assertForbidden();
    }

    public function test_user_can_create_item_with_auto_code_and_image_upload(): void
    {
        Storage::fake('public');

        $laboran = User::factory()->create(['role' => User::ROLE_LABORAN]);
        $category = Category::create(['code' => 'KMP', 'name' => 'Komputer', 'is_active' => true]);
        $location = Location::create(['code' => 'LAB-01', 'name' => 'Lab Komputer 1', 'is_active' => true]);

        $response = $this->actingAs($laboran)->post('/barang', [
            'item_code' => '',
            'name' => 'Laptop Dell Latitude',
            'category_id' => $category->id,
            'current_location_id' => $location->id,
            'condition' => Item::CONDITION_GOOD,
            'image' => UploadedFile::fake()->image('laptop.png', 400, 300),
        ]);

        $item = Item::firstOrFail();
        $response->assertRedirect(route('items.show', $item));
        $this->assertStringStartsWith('INV-', $item->item_code);
        $this->assertSame(Item::STATUS_AVAILABLE, $item->operational_status);
        $this->assertNotNull($item->image_path);
        Storage::disk('public')->assertExists($item->image_path);
    }

    public function test_create_item_rejects_empty_required_fields_and_duplicate_code(): void
    {
        $admin = User::factory()->admin()->create();
        $category = Category::create(['code' => 'KMP', 'name' => 'Komputer', 'is_active' => true]);
        $location = Location::create(['code' => 'LAB-01', 'name' => 'Lab Komputer 1', 'is_active' => true]);

        // Empty required fields
        $this->actingAs($admin)->post('/barang', [])
            ->assertSessionHasErrors(['name', 'category_id', 'current_location_id', 'condition']);

        Item::create([
            'item_code' => 'INV-2026-0001',
            'name' => 'Proyektor',
            'category_id' => $category->id,
            'current_location_id' => $location->id,
            'condition' => Item::CONDITION_GOOD,
            'operational_status' => Item::STATUS_AVAILABLE,
        ]);

        // Duplicate item_code
        $this->actingAs($admin)->post('/barang', [
            'item_code' => 'INV-2026-0001',
            'name' => 'Proyektor Baru',
            'category_id' => $category->id,
            'current_location_id' => $location->id,
            'condition' => Item::CONDITION_GOOD,
        ])->assertSessionHasErrors('item_code');
    }

    public function test_damaged_item_cannot_be_marked_available(): void
    {
        $admin = User::factory()->admin()->create();
        $category = Category::create(['code' => 'KMP', 'name' => 'Komputer', 'is_active' => true]);
        $location = Location::create(['code' => 'LAB-01', 'name' => 'Lab Komputer 1', 'is_active' => true]);

        // Creating damaged item without explicit status sets maintenance
        $this->actingAs($admin)->post('/barang', [
            'name' => 'Printer Rusak',
            'category_id' => $category->id,
            'current_location_id' => $location->id,
            'condition' => Item::CONDITION_MINOR_DAMAGE,
        ])->assertRedirect();

        $item = Item::where('name', 'Printer Rusak')->firstOrFail();
        $this->assertSame(Item::STATUS_MAINTENANCE, $item->operational_status);

        // Attempting to force available while damaged fails validation
        $this->actingAs($admin)->put("/barang/{$item->id}", [
            'item_code' => $item->item_code,
            'name' => $item->name,
            'category_id' => $category->id,
            'condition' => Item::CONDITION_MINOR_DAMAGE,
            'operational_status' => Item::STATUS_AVAILABLE,
        ])->assertSessionHasErrors('operational_status');
    }

    public function test_search_and_filter_items_work_accurately(): void
    {
        $user = User::factory()->create();
        $cat1 = Category::create(['code' => 'KMP', 'name' => 'Komputer', 'is_active' => true]);
        $cat2 = Category::create(['code' => 'PRY', 'name' => 'Proyektor', 'is_active' => true]);
        $loc1 = Location::create(['code' => 'LAB-01', 'name' => 'Lab 1', 'is_active' => true]);

        Item::create([
            'item_code' => 'INV-2026-0001',
            'name' => 'Laptop ASUS',
            'category_id' => $cat1->id,
            'current_location_id' => $loc1->id,
            'condition' => Item::CONDITION_GOOD,
            'operational_status' => Item::STATUS_AVAILABLE,
        ]);

        Item::create([
            'item_code' => 'INV-2026-0002',
            'name' => 'Proyektor Epson',
            'category_id' => $cat2->id,
            'current_location_id' => $loc1->id,
            'condition' => Item::CONDITION_MINOR_DAMAGE,
            'operational_status' => Item::STATUS_MAINTENANCE,
        ]);

        $this->actingAs($user)->get('/barang?search=Epson')
            ->assertOk()
            ->assertSee('Proyektor Epson')
            ->assertDontSee('Laptop ASUS');

        $this->actingAs($user)->get('/barang?status=maintenance')
            ->assertOk()
            ->assertSee('Proyektor Epson')
            ->assertDontSee('Laptop ASUS');
    }

    public function test_deactivating_category_and_location_preserves_existing_items(): void
    {
        $admin = User::factory()->admin()->create();
        $category = Category::create(['code' => 'KMP', 'name' => 'Komputer Lama', 'is_active' => true]);
        $location = Location::create(['code' => 'LAB-OLD', 'name' => 'Lab Lama', 'is_active' => true]);

        $item = Item::create([
            'item_code' => 'INV-2026-0010',
            'name' => 'PC Workstation',
            'category_id' => $category->id,
            'current_location_id' => $location->id,
            'condition' => Item::CONDITION_GOOD,
            'operational_status' => Item::STATUS_AVAILABLE,
        ]);

        $this->actingAs($admin)->patch("/kategori/{$category->id}/status");
        $this->actingAs($admin)->patch("/lokasi/{$location->id}/status");

        $this->assertFalse($category->fresh()->is_active);
        $this->assertFalse($location->fresh()->is_active);

        // Historical item detail still opens cleanly and shows inactive category/location
        $this->actingAs($admin)->get(route('items.show', $item))
            ->assertOk()
            ->assertSee('Komputer Lama')
            ->assertSee('Lab Lama');

        // Inactive category cannot be picked for brand new item
        $activeLoc = Location::create(['code' => 'LAB-NEW', 'name' => 'Lab Baru', 'is_active' => true]);
        $this->actingAs($admin)->post('/barang', [
            'name' => 'Barang Baru',
            'category_id' => $category->id,
            'current_location_id' => $activeLoc->id,
            'condition' => Item::CONDITION_GOOD,
        ])->assertSessionHasErrors('category_id');
    }

    public function test_laboran_cannot_dispose_item_and_borrowed_item_cannot_be_disposed(): void
    {
        $admin = User::factory()->admin()->create();
        $laboran = User::factory()->create(['role' => User::ROLE_LABORAN]);
        $category = Category::create(['code' => 'KMP', 'name' => 'Komputer', 'is_active' => true]);
        $location = Location::create(['code' => 'LAB-01', 'name' => 'Lab 1', 'is_active' => true]);

        $item = Item::create([
            'item_code' => 'INV-2026-0020',
            'name' => 'Laptop Pinjaman',
            'category_id' => $category->id,
            'current_location_id' => $location->id,
            'condition' => Item::CONDITION_GOOD,
            'operational_status' => Item::STATUS_AVAILABLE,
        ]);

        // Laboran gets 403 on dispose route & lost/disposed status change
        $this->actingAs($laboran)->patch(route('items.dispose', $item))->assertForbidden();
        $this->actingAs($laboran)->put(route('items.update', $item), [
            'item_code' => $item->item_code,
            'name' => $item->name,
            'category_id' => $category->id,
            'condition' => Item::CONDITION_GOOD,
            'operational_status' => Item::STATUS_DISPOSED,
        ])->assertForbidden();

        // Borrow the item
        $loan = Loan::create([
            'loan_code' => 'PJM-2026-0001',
            'borrower_name' => 'Gilang Ramadhan',
            'borrower_type' => Loan::BORROWER_STUDENT,
            'loan_date' => now()->toDateString(),
            'due_date' => now()->addDays(3)->toDateString(),
            'created_by' => $admin->id,
        ]);

        LoanItem::create([
            'loan_id' => $loan->id,
            'item_id' => $item->id,
        ]);

        // Even Admin cannot dispose while item is actively borrowed
        $this->actingAs($admin)->patch(route('items.dispose', $item))
            ->assertSessionHasErrors('operational_status');
        $this->assertSame(Item::STATUS_AVAILABLE, $item->fresh()->operational_status);
    }
}
