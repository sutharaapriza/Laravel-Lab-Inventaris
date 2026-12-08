<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use App\Models\Location;
use App\Services\ReportService;
use App\Support\FormatHelper;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function __construct(
        private readonly ReportService $reportService
    ) {}

    public function index(Request $request): View
    {
        $filters = $request->only(['search', 'category_id', 'location_id', 'condition', 'status']);
        $query = $this->reportService->inventoryQuery($filters);
        $summary = $this->reportService->summarizeInventory($query);

        $items = $query->paginate(20)->withQueryString();
        $categories = Category::orderBy('name')->get();
        $locations = Location::orderBy('name')->get();

        return view('reports.inventory', compact('items', 'summary', 'filters', 'categories', 'locations'));
    }

    public function byLocation(Request $request): View
    {
        $filters = $request->only(['location_id', 'is_active']);
        $locationStats = $this->reportService->locationSummary($filters);
        $locations = Location::orderBy('name')->get();

        $selectedLocationItems = collect();
        if (! empty($filters['location_id'])) {
            $selectedLocationItems = $this->reportService
                ->inventoryQuery(['location_id' => $filters['location_id']])
                ->get();
        }

        return view('reports.by-location', compact('locationStats', 'locations', 'filters', 'selectedLocationItems'));
    }

    public function byCategory(Request $request): View
    {
        $filters = $request->only(['category_id', 'is_active']);
        $categoryStats = $this->reportService->categorySummary($filters);
        $categories = Category::orderBy('name')->get();

        $selectedCategoryItems = collect();
        if (! empty($filters['category_id'])) {
            $selectedCategoryItems = $this->reportService
                ->inventoryQuery(['category_id' => $filters['category_id']])
                ->get();
        }

        return view('reports.by-category', compact('categoryStats', 'categories', 'filters', 'selectedCategoryItems'));
    }

    public function condition(Request $request): View
    {
        $filters = $request->only(['condition', 'category_id', 'location_id']);
        $query = $this->reportService->conditionQuery($filters);
        $summary = $this->reportService->summarizeCondition($query);

        $items = $query->paginate(20)->withQueryString();
        $categories = Category::orderBy('name')->get();
        $locations = Location::orderBy('name')->get();

        return view('reports.condition', compact('items', 'summary', 'filters', 'categories', 'locations'));
    }

    public function mutations(Request $request): View
    {
        $filters = $request->only(['search', 'item_id', 'from_location_id', 'to_location_id', 'date_from', 'date_to']);
        $query = $this->reportService->mutationsQuery($filters);
        $totalMutations = (clone $query)->count();

        $mutations = $query->paginate(20)->withQueryString();
        $items = Item::orderBy('name')->get();
        $locations = Location::orderBy('name')->get();

        return view('reports.mutations', compact('mutations', 'totalMutations', 'filters', 'items', 'locations'));
    }

    public function loans(Request $request): View
    {
        $filters = $request->only(['search', 'status', 'borrower_type', 'date_from', 'date_to']);
        $query = $this->reportService->loansQuery($filters);
        $summary = $this->reportService->summarizeLoans($query);

        $loans = $query->paginate(20)->withQueryString();

        return view('reports.loans', compact('loans', 'summary', 'filters'));
    }

    public function overdue(Request $request): View
    {
        $filters = $request->only(['search', 'borrower_type', 'due_from', 'due_to']);
        $query = $this->reportService->overdueQuery($filters);
        $totalOverdue = (clone $query)->count();

        $loans = $query->paginate(20)->withQueryString();

        return view('reports.overdue', compact('loans', 'totalOverdue', 'filters'));
    }

    public function exportCsv(Request $request, string $type): StreamedResponse
    {
        $filename = "laporan-{$type}-" . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($request, $type) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM for Excel compatibility
            fwrite($handle, "\xEF\xBB\xBF");

            match ($type) {
                'inventory' => $this->streamInventoryCsv($handle, $request->all()),
                'by-location' => $this->streamLocationCsv($handle, $request->all()),
                'by-category' => $this->streamCategoryCsv($handle, $request->all()),
                'condition' => $this->streamConditionCsv($handle, $request->all()),
                'mutations' => $this->streamMutationsCsv($handle, $request->all()),
                'loans' => $this->streamLoansCsv($handle, $request->all()),
                'overdue' => $this->streamOverdueCsv($handle, $request->all()),
                default => abort(404),
            };

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function streamInventoryCsv($handle, array $filters): void
    {
        fputcsv($handle, ['Kode Inventaris', 'Nama Barang', 'Kategori', 'Lokasi', 'Merek/Model', 'Kondisi', 'Status', 'Nilai Perolehan']);
        foreach ($this->reportService->inventoryQuery($filters)->get() as $item) {
            fputcsv($handle, [
                $item->item_code,
                $item->name,
                $item->category?->name ?? '-',
                $item->currentLocation?->name ?? '-',
                trim(($item->brand ?? '') . ' ' . ($item->model ?? '')) ?: '-',
                $item->conditionLabel(),
                $item->effectiveStatusLabel(),
                $item->acquisition_cost !== null ? (string) $item->acquisition_cost : '0',
            ]);
        }
    }

    private function streamLocationCsv($handle, array $filters): void
    {
        fputcsv($handle, ['Kode Lokasi', 'Nama Lokasi', 'Gedung/Ruang', 'Status', 'Total Barang', 'Tersedia', 'Dipinjam', 'Perawatan', 'Hilang/Dihapuskan', 'Total Nilai Perolehan']);
        foreach ($this->reportService->locationSummary($filters) as $loc) {
            fputcsv($handle, [
                $loc->code,
                $loc->name,
                collect([$loc->building, $loc->room])->filter()->implode(' - ') ?: '-',
                $loc->is_active ? 'Aktif' : 'Nonaktif',
                $loc->items_count,
                $loc->available_items_count,
                $loc->borrowed_items_count,
                $loc->maintenance_items_count,
                $loc->inactive_items_count,
                $loc->items_sum_acquisition_cost ?? 0,
            ]);
        }
    }

    private function streamCategoryCsv($handle, array $filters): void
    {
        fputcsv($handle, ['Kode Kategori', 'Nama Kategori', 'Status', 'Total Barang', 'Baik', 'Rusak Ringan', 'Rusak Berat', 'Dipinjam', 'Total Nilai Perolehan']);
        foreach ($this->reportService->categorySummary($filters) as $cat) {
            fputcsv($handle, [
                $cat->code,
                $cat->name,
                $cat->is_active ? 'Aktif' : 'Nonaktif',
                $cat->items_count,
                $cat->good_items_count,
                $cat->minor_damage_items_count,
                $cat->major_damage_items_count,
                $cat->borrowed_items_count,
                $cat->items_sum_acquisition_cost ?? 0,
            ]);
        }
    }

    private function streamConditionCsv($handle, array $filters): void
    {
        fputcsv($handle, ['Kode Inventaris', 'Nama Barang', 'Kategori', 'Lokasi', 'Kondisi', 'Status Operasional']);
        foreach ($this->reportService->conditionQuery($filters)->get() as $item) {
            fputcsv($handle, [
                $item->item_code,
                $item->name,
                $item->category?->name ?? '-',
                $item->currentLocation?->name ?? '-',
                $item->conditionLabel(),
                $item->effectiveStatusLabel(),
            ]);
        }
    }

    private function streamMutationsCsv($handle, array $filters): void
    {
        fputcsv($handle, ['Kode Mutasi', 'Tanggal', 'Kode Barang', 'Nama Barang', 'Lokasi Asal', 'Lokasi Tujuan', 'Alasan', 'Petugas']);
        foreach ($this->reportService->mutationsQuery($filters)->get() as $m) {
            fputcsv($handle, [
                $m->mutation_code,
                FormatHelper::tanggal($m->mutation_date),
                $m->item?->item_code ?? '-',
                $m->item?->name ?? '-',
                $m->fromLocation?->name ?? '-',
                $m->toLocation?->name ?? '-',
                $m->reason,
                $m->creator?->name ?? '-',
            ]);
        }
    }

    private function streamLoansCsv($handle, array $filters): void
    {
        fputcsv($handle, ['Kode Pinjam', 'Peminjam', 'Jenis', 'NIM/NIP', 'Tanggal Pinjam', 'Jatuh Tempo', 'Total Unit', 'Sudah Kembali', 'Status']);
        foreach ($this->reportService->loansQuery($filters)->get() as $loan) {
            fputcsv($handle, [
                $loan->loan_code,
                $loan->borrower_name,
                $loan->borrowerTypeLabel(),
                $loan->borrower_identifier ?: '-',
                FormatHelper::tanggal($loan->loan_date),
                FormatHelper::tanggal($loan->due_date),
                $loan->loanItems->count(),
                $loan->loanItems->whereNotNull('returned_at')->count(),
                $loan->statusLabel(),
            ]);
        }
    }

    private function streamOverdueCsv($handle, array $filters): void
    {
        fputcsv($handle, ['Kode Pinjam', 'Peminjam', 'Jenis', 'Kontak', 'Tanggal Pinjam', 'Jatuh Tempo', 'Terlambat (Hari)', 'Barang Belum Kembali']);
        foreach ($this->reportService->overdueQuery($filters)->get() as $loan) {
            $daysLate = $loan->due_date->copy()->startOfDay()->diffInDays(now()->startOfDay());
            $itemsList = $loan->loanItems->whereNull('returned_at')
                ->map(fn ($li) => $li->item ? "{$li->item->item_code} ({$li->item->name})" : null)
                ->filter()
                ->implode('; ');

            fputcsv($handle, [
                $loan->loan_code,
                $loan->borrower_name,
                $loan->borrowerTypeLabel(),
                $loan->borrower_phone ?: '-',
                FormatHelper::tanggal($loan->loan_date),
                FormatHelper::tanggal($loan->due_date),
                $daysLate,
                $itemsList,
            ]);
        }
    }
}
