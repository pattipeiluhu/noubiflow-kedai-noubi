<?php
namespace App\Http\Controllers;

use App\Models\{DeliveryZone, Order, PoBatch};
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class KatalogController extends Controller
{
    public function index()
    {
        return view('katalog.index', [
            'batch' => PoBatch::open()->with(['products' => fn ($q) => $q->where('is_active', true)])->orderBy('close_at')->first(),
            'zones' => DeliveryZone::orderBy('name')->get(),
        ]);
    }

    public function checkout(Request $request)
    {
        $data = $request->validate([
            'po_batch_id' => 'required|integer',
            'customer_name' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'method' => 'required|in:pickup,kirim',
            'delivery_zone_id' => 'required_if:method,kirim|nullable|exists:delivery_zones,id',
            'address' => 'required_if:method,kirim|nullable|string|max:500',
            'qty' => 'required|array',
            'qty.*' => 'nullable|integer|min:0|max:1000',
        ]);

        $order = DB::transaction(function () use ($data) {
            // lockForUpdate mencegah kuota terlampaui saat checkout bersamaan
            $batch = PoBatch::open()->lockForUpdate()->findOrFail($data['po_batch_id']);
            $items = [];
            foreach ($batch->products()->where('is_active', true)->get() as $product) {
                $qty = (int) ($data['qty'][$product->id] ?? 0);
                if ($qty === 0) continue;
                if ($qty > $batch->remaining($product)) {
                    throw ValidationException::withMessages(['qty' => "Kuota {$product->name} tidak cukup."]);
                }
                $items[] = ['product_id' => $product->id, 'qty' => $qty, 'price' => $product->price];
            }
            if (! $items) {
                throw ValidationException::withMessages(['qty' => 'Pilih minimal satu produk.']);
            }

            $kirim = $data['method'] === 'kirim';
            $zone = $kirim ? DeliveryZone::find($data['delivery_zone_id']) : null;
            $subtotal = collect($items)->sum(fn ($i) => $i['qty'] * $i['price']);
            $fee = $zone->fee ?? 0;

            $order = Order::create([
                'code' => 'NB-'.Str::upper(Str::random(10)),
                'po_batch_id' => $batch->id,
                'delivery_zone_id' => $zone?->id,
                'customer_name' => $data['customer_name'],
                'phone' => $data['phone'],
                'address' => $kirim ? $data['address'] : null,
                'subtotal' => $subtotal,
                'shipping_fee' => $fee,
                'total' => $subtotal + $fee,
            ]);
            $order->items()->createMany($items);
            return $order;
        });

        return redirect()->route('katalog.status', $order)->with('success', "Pesanan dibuat. Simpan kode: {$order->code}");
    }

    public function track(Request $request)
    {
        $order = Order::where('code', Str::upper(trim($request->input('code', ''))))->first();
        return $order ? redirect()->route('katalog.status', $order) : back()->with('error', 'Kode pesanan tidak ditemukan.');
    }

    public function status(Order $order)
    {
        return view('katalog.status', ['order' => $order->load('items.product', 'batch', 'zone')]);
    }

    public function uploadProof(Request $request, Order $order)
    {
        abort_unless(in_array($order->status, ['menunggu_pembayaran', 'menunggu_verifikasi']), 403);
        $request->validate(['proof' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048']);
        $order->update([
            'payment_proof_path' => $request->file('proof')->store('bukti-bayar', 'local'),
            'status' => 'menunggu_verifikasi',
        ]);
        return back()->with('success', 'Bukti bayar terkirim.');
    }

    public function invoice(Order $order)
    {
        return Pdf::loadView('katalog.invoice', ['order' => $order->load('items.product', 'batch', 'zone')])
            ->download("invoice-{$order->code}.pdf");
    }
}
