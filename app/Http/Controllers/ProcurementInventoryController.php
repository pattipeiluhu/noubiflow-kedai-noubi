<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\RawMaterial;
use App\Models\StockBatch;
use App\Models\Supplier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProcurementInventoryController extends Controller
{
    public function index(): View
    {
        $suppliers = Supplier::latest()->get();
        $rawMaterials = RawMaterial::with('batches')->orderBy('code')->get();
        $purchases = Purchase::with(['supplier', 'batches.rawMaterial'])
            ->latest('purchase_date')
            ->latest('id')
            ->get();
        $batches = StockBatch::with(['rawMaterial', 'purchase.supplier'])
            ->fifoOrder()
            ->get();

        return view('procurement.index', compact(
            'suppliers',
            'rawMaterials',
            'purchases',
            'batches'
        ));
    }

    public function storeSupplier(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'supplier_type' => ['required', 'in:nelayan_lokal,supplier_umum'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
        ]);

        Supplier::create($validated);

        return back()->with('success', 'Data supplier / nelayan lokal berhasil ditambahkan.');
    }

    public function storeRawMaterial(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:30', 'unique:raw_materials,code'],
            'name' => ['required', 'string', 'max:255'],
            'unit' => ['required', 'string', 'max:20'],
            'safety_stock' => ['required', 'numeric', 'min:0'],
            'reorder_point' => ['required', 'numeric', 'min:0'],
        ]);

        RawMaterial::create($validated);

        return back()->with('success', 'Data bahan baku berhasil ditambahkan.');
    }

    public function storePurchase(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'invoice_number' => ['required', 'string', 'max:50', 'unique:purchases,invoice_number'],
            'supplier_id' => ['required', 'exists:suppliers,id'],
            'purchase_date' => ['required', 'date'],
            'raw_material_id' => ['required', 'exists:raw_materials,id'],
            'batch_code' => ['required', 'string', 'max:50', 'unique:stock_batches,batch_code'],
            'qty' => ['required', 'numeric', 'gt:0'],
            'unit_cost' => ['required', 'numeric', 'min:0'],
            'expired_date' => ['nullable', 'date'],
            'receipt' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'notes' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($request, $validated) {
            $receiptPath = null;
            $receiptOriginalName = null;

            if ($request->hasFile('receipt')) {
                $file = $request->file('receipt');
                $receiptOriginalName = $file->getClientOriginalName();
                $receiptPath = $file->store('receipts', 'public');
            }

            $totalAmount = (float) $validated['qty'] * (float) $validated['unit_cost'];

            $purchase = Purchase::create([
                'invoice_number' => $validated['invoice_number'],
                'supplier_id' => $validated['supplier_id'],
                'purchase_date' => $validated['purchase_date'],
                'total_amount' => $totalAmount,
                'receipt_path' => $receiptPath,
                'receipt_original_name' => $receiptOriginalName,
                'notes' => $validated['notes'] ?? null,
            ]);

            StockBatch::create([
                'batch_code' => $validated['batch_code'],
                'raw_material_id' => $validated['raw_material_id'],
                'purchase_id' => $purchase->id,
                'received_date' => $validated['purchase_date'],
                'expired_date' => $validated['expired_date'] ?? null,
                'initial_qty' => $validated['qty'],
                'remaining_qty' => $validated['qty'],
                'unit_cost' => $validated['unit_cost'],
            ]);
        });

        return back()->with('success', 'Transaksi pembelian dan batch stok FIFO berhasil dicatat.');
    }

    public function downloadReceipt(Purchase $purchase): StreamedResponse|RedirectResponse
    {
        if (! $purchase->receipt_path || ! Storage::disk('public')->exists($purchase->receipt_path)) {
            return back()->with('error', 'File nota supplier tidak ditemukan.');
        }

        $downloadName = $purchase->receipt_original_name ?: basename($purchase->receipt_path);

        return Storage::disk('public')->download($purchase->receipt_path, $downloadName);
    }

    public function consumeStockFifo(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'raw_material_id' => ['required', 'exists:raw_materials,id'],
            'qty_used' => ['required', 'numeric', 'gt:0'],
        ]);

        try {
            DB::transaction(function () use ($validated) {
                $batches = StockBatch::where('raw_material_id', $validated['raw_material_id'])
                    ->where('remaining_qty', '>', 0)
                    ->fifoOrder()
                    ->lockForUpdate()
                    ->get();

                $available = (float) $batches->sum('remaining_qty');
                $needed = (float) $validated['qty_used'];

                if ($needed > $available) {
                    throw new \RuntimeException('Stok batch aktif tidak mencukupi jumlah pemakaian.');
                }

                $remainingToDeduct = $needed;

                foreach ($batches as $batch) {
                    if ($remainingToDeduct <= 0) {
                        break;
                    }

                    $currentBatchQty = (float) $batch->remaining_qty;
                    $deduct = min($currentBatchQty, $remainingToDeduct);

                    $batch->update([
                        'remaining_qty' => $currentBatchQty - $deduct,
                    ]);

                    $remainingToDeduct -= $deduct;
                }
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Pemakaian stok berhasil diproses menggunakan urutan FIFO.');
    }
}