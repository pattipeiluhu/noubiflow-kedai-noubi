<?php
namespace App\Http\Controllers;

use App\Models\{DeliveryZone, Order, OrderItem, PoBatch, Product};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KatalogAdminController extends Controller
{
    public function index()
    {
        return view('katalog.admin', [
            'products' => Product::orderBy('name')->get(),
            'batches' => PoBatch::with('products')->latest()->get(),
            'zones' => DeliveryZone::orderBy('name')->get(),
            'orders' => Order::with('batch', 'zone')->latest()->get(),
        ]);
    }

    public function saveProduct(Request $request, ?Product $product = null)
    {
        $data = $request->validate([
            'name' => 'required|max:100',
            'category' => 'required|in:pempek,tekwan,frozen',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|max:500',
            'photo' => 'nullable|image|max:2048',
        ]);
        $product ??= new Product;
        if ($request->hasFile('photo')) {
            if ($product->photo_path) Storage::disk('public')->delete($product->photo_path);
            $data['photo_path'] = $request->file('photo')->store('produk', 'public');
        }
        unset($data['photo']);
        $data['is_active'] = $request->boolean('is_active');
        $product->fill($data)->save();
        return back()->with('success', 'Produk disimpan.');
    }

    public function deleteProduct(Product $product)
    {
        if (OrderItem::where('product_id', $product->id)->exists()) {
            return back()->with('error', 'Produk sudah pernah dipesan, nonaktifkan saja.');
        }
        if ($product->photo_path) Storage::disk('public')->delete($product->photo_path);
        $product->delete();
        return back()->with('success', 'Produk dihapus.');
    }

    public function storeBatch(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|max:100',
            'open_at' => 'required|date',
            'close_at' => 'required|date|after:open_at',
            'delivery_date' => 'required|date|after_or_equal:close_at',
            'quota' => 'required|array',
            'quota.*' => 'nullable|integer|min:0',
        ], ['delivery_date.after_or_equal' => 'Tanggal kirim harus setelah PO ditutup.']);
        $quota = collect($data['quota'])->filter()->map(fn ($q) => ['quota' => $q]);
        if ($quota->isEmpty()) return back()->with('error', 'Isi kuota minimal satu produk.')->withInput();
        PoBatch::create($data)->products()->attach($quota->all());
        return back()->with('success', 'Batch PO dibuat.');
    }

    public function toggleBatch(PoBatch $batch)
    {
        $batch->update(['is_active' => ! $batch->is_active]);
        return back();
    }

    public function storeZone(Request $request)
    {
        DeliveryZone::create($request->validate(['name' => 'required|max:100', 'type' => 'required|in:lokal,luar_kota', 'fee' => 'required|numeric|min:0']));
        return back()->with('success', 'Zona ditambahkan.');
    }

    public function updateStatus(Request $request, Order $order)
    {
        $order->update($request->validate(['status' => 'required|in:'.implode(',', Order::STATUSES)]));
        return back()->with('success', 'Status diperbarui.');
    }

    public function proof(Order $order)
    {
        abort_unless($order->payment_proof_path, 404);
        return Storage::disk('local')->download($order->payment_proof_path);
    }
}
