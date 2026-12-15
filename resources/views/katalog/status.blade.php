@extends('layouts.katalog')
@section('content')
<div class="card card-body">
  <h4>Pesanan {{ $order->code }}</h4>
  <p>Status: <span class="badge text-bg-primary">{{ Str::headline($order->status) }}</span></p>
  @include('katalog.invoice-table')
  <a href="{{ route('katalog.invoice', $order) }}" class="btn btn-outline-dark mb-3">Unduh Invoice PDF</a>
  @if (in_array($order->status, ['menunggu_pembayaran', 'menunggu_verifikasi']))
  <form method="POST" action="{{ route('katalog.proof', $order) }}" enctype="multipart/form-data" class="input-group">
    @csrf
    <input type="file" name="proof" class="form-control" accept=".jpg,.jpeg,.png,.pdf" required>
    <button class="btn btn-success">Upload Bukti Bayar</button>
  </form>
  @endif
</div>
@endsection
