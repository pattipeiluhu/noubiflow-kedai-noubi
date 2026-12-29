<?php

namespace App\Http\Controllers;

use App\Models\CashFlow;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanDashboardController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $type = $request->input('type');

        $flows = $this->filteredFlowsQuery($request)->get();

        $totalInflow = (float) $flows->where('type', 'inflow')->sum('amount');
        $totalOutflow = (float) $flows->where('type', 'outflow')->sum('amount');
        $netCashFlow = $totalInflow - $totalOutflow;

        // Data ringkas untuk Chart.js (diurutkan kronologis)
        $chartRows = $flows
            ->sortBy('transaction_date')
            ->groupBy(fn ($row) => Carbon::parse($row->transaction_date)->format('Y-m-d'))
            ->map(function ($items, $date) {
                return [
                    'date' => $date,
                    'inflow' => (float) $items->where('type', 'inflow')->sum('amount'),
                    'outflow' => (float) $items->where('type', 'outflow')->sum('amount'),
                ];
            })
            ->values();

        // Rekap Batch PO (berdasarkan cash_flows yang terhubung ke purchases)
        $batchPoRecap = CashFlow::query()
            ->whereNotNull('purchase_id')
            ->selectRaw('purchase_id, COUNT(*) as total_transaksi, SUM(amount) as total_nominal, MAX(transaction_date) as terakhir_transaksi')
            ->groupBy('purchase_id')
            ->orderByDesc('purchase_id')
            ->get();

        // Rekap Omset per Menu (fallback aman bila tabel POS/order belum tersedia)
        $menuRevenueRecap = collect();
        if (Schema::hasTable('order_items') && Schema::hasTable('menus')) {
            $menuRevenueRecap = DB::table('order_items')
                ->join('menus', 'order_items.menu_id', '=', 'menus.id')
                ->selectRaw('menus.name as menu_name, SUM(order_items.quantity) as total_qty, SUM(order_items.subtotal) as total_omset')
                ->groupBy('menus.id', 'menus.name')
                ->orderByDesc('total_omset')
                ->get();
        }

        return view('laporan.dashboard', compact(
            'flows',
            'totalInflow',
            'totalOutflow',
            'netCashFlow',
            'chartRows',
            'batchPoRecap',
            'menuRevenueRecap',
            'startDate',
            'endDate',
            'type'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'reference_code'   => ['required', 'string', 'max:50', 'unique:cash_flows,reference_code'],
            'transaction_date' => ['required', 'date'],
            'type'             => ['required', 'in:inflow,outflow'],
            'category'         => ['required', 'string', 'max:100'],
            'amount'           => ['required', 'numeric', 'min:1'],
            'notes'            => ['nullable', 'string', 'max:255'],
        ]);

        CashFlow::create([
            'purchase_id'      => null, // sengaja null agar tidak bentrok dengan sync purchases
            'reference_code'   => strtoupper(trim($validated['reference_code'])),
            'transaction_date' => $validated['transaction_date'],
            'type'             => $validated['type'],
            'category'         => trim($validated['category']),
            'amount'           => $validated['amount'],
            'notes'            => $validated['notes'] ?? null,
        ]);

        return redirect()
            ->route('laporan.dashboard')
            ->with('success', 'Transaksi arus kas manual berhasil disimpan.');
    }

    public function exportExcel(Request $request): StreamedResponse
    {
        $flows = $this->filteredFlowsQuery($request)->get();
        $filename = 'laporan-arus-kas-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($flows) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM agar langsung rapi saat dibuka di Microsoft Excel
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, ['Tanggal', 'Kode Ref', 'Purchase ID', 'Tipe', 'Kategori', 'Nominal', 'Catatan']);

            foreach ($flows as $flow) {
                fputcsv($handle, [
                    Carbon::parse($flow->transaction_date)->format('Y-m-d'),
                    $flow->reference_code,
                    $flow->purchase_id ?? '-',
                    strtoupper($flow->type),
                    $flow->category,
                    (float) $flow->amount,
                    $flow->notes ?? '',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function exportPdf(Request $request)
    {
        $flows = $this->filteredFlowsQuery($request)->get();
        $totalInflow = (float) $flows->where('type', 'inflow')->sum('amount');
        $totalOutflow = (float) $flows->where('type', 'outflow')->sum('amount');
        $netCashFlow = $totalInflow - $totalOutflow;

        if (class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('laporan.pdf', compact(
                'flows',
                'totalInflow',
                'totalOutflow',
                'netCashFlow'
            ));

            return $pdf->download('laporan-arus-kas-' . now()->format('Ymd-His') . '.pdf');
        }

        return response()->view('laporan.pdf', compact(
            'flows',
            'totalInflow',
            'totalOutflow',
            'netCashFlow'
        ));
    }

    private function filteredFlowsQuery(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $type = $request->input('type');

        $query = CashFlow::query()
            ->orderByDesc('transaction_date')
            ->orderByDesc('id');

        if ($startDate) {
            $query->whereDate('transaction_date', '>=', $startDate);
        }

        if ($endDate) {
            $query->whereDate('transaction_date', '<=', $endDate);
        }

        if (in_array($type, ['inflow', 'outflow'], true)) {
            $query->where('type', $type);
        }

        return $query;
    }
}
