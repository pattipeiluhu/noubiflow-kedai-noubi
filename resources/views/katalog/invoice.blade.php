<body style="font-family: DejaVu Sans, sans-serif; font-size: 12px">
<h2>Kedai Noubi</h2>
<p>Invoice {{ $order->code }} · {{ $order->created_at->format('d/m/Y') }}</p>
@include('katalog.invoice-table')
</body>
