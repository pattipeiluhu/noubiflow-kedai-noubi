<p>{{ $order->customer_name }} · {{ $order->phone }}<br>
{{ $order->zone ? 'Dikirim ke '.$order->address.' ('.$order->zone->name.')' : 'Ambil sendiri' }} · {{ $order->batch->delivery_date->format('d/m/Y') }}</p>
<table class="table" width="100%" cellpadding="6">
<tr><th align="left">Produk</th><th>Qty</th><th align="right">Jumlah</th></tr>
@foreach ($order->items as $i)
<tr><td>{{ $i->product->name }}</td><td align="center">{{ $i->qty }}</td><td align="right">Rp {{ number_format($i->qty * $i->price, 0, ',', '.') }}</td></tr>
@endforeach
<tr><td colspan="2">Ongkir</td><td align="right">Rp {{ number_format($order->shipping_fee, 0, ',', '.') }}</td></tr>
<tr><th colspan="2" align="left">Total</th><th align="right">Rp {{ number_format($order->total, 0, ',', '.') }}</th></tr>
</table>
