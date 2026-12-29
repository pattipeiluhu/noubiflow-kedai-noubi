@extends('layouts.katalog')
@section('content')
@if (! $batch)
  <div class="alert alert-info">Belum ada batch Pre-Order yang dibuka.</div>
@else
<h4>{{ $batch->name }}</h4>
<p class="text-muted">Tutup {{ $batch->close_at->format('d/m/Y H:i') }} · Dikirim {{ $batch->delivery_date->format('d/m/Y') }}</p>
<form method="POST" action="{{ route('katalog.checkout') }}">
@csrf
<input type="hidden" name="po_batch_id" value="{{ $batch->id }}">
<div class="row g-3 mb-4">
@foreach ($batch->products as $p)
  @php $sisa = $batch->remaining($p); @endphp
  <div class="col-md-4"><div class="card h-100">
    @if ($p->photo_path)<img src="{{ asset('storage/'.$p->photo_path) }}" class="card-img-top" style="height:180px;object-fit:cover" alt="{{ $p->name }}">@endif
    <div class="card-body">
      <h5>{{ $p->name }}</h5><p class="mb-1">{{ $p->description }}</p>
      <p class="fw-bold mb-1">Rp {{ number_format($p->price, 0, ',', '.') }}</p>
      <small>Sisa kuota: {{ $sisa }}</small>
      <input type="number" name="qty[{{ $p->id }}]" class="form-control mt-2" min="0" max="{{ $sisa }}" value="{{ old('qty.'.$p->id, 0) }}" @disabled($sisa === 0)>
    </div>
  </div></div>
@endforeach
</div>
<div class="card card-body">
  <div class="row g-3">
    <div class="col-md-6"><input name="customer_name" class="form-control" placeholder="Nama" value="{{ old('customer_name') }}" required></div>
    <div class="col-md-6"><input name="phone" class="form-control" placeholder="No. WhatsApp" value="{{ old('phone') }}" required></div>
    <div class="col-md-6"><select name="method" class="form-select"><option value="pickup">Ambil sendiri</option><option value="kirim" @selected(old('method') === 'kirim')>Dikirim</option></select></div>
    <div class="col-md-6"><select name="delivery_zone_id" class="form-select"><option value="">Zona (jika dikirim)</option>
      @foreach ($zones as $z)<option value="{{ $z->id }}" @selected(old('delivery_zone_id') == $z->id)>{{ $z->name }} (Rp {{ number_format($z->fee, 0, ',', '.') }})</option>@endforeach
    </select></div>
    <div class="col-12"><textarea name="address" class="form-control" placeholder="Alamat (jika dikirim)">{{ old('address') }}</textarea></div>
    <div class="col-12"><button class="btn btn-success w-100">Pesan</button></div>
  </div>
</div>
</form>
@endif
@endsection
