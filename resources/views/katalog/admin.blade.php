@extends('layouts.katalog')
@section('content')
<h5>Produk</h5>
@foreach ($products->concat([new \App\Models\Product(['is_active' => true])]) as $p)
<div class="d-flex gap-2 mb-2">
<form method="POST" enctype="multipart/form-data" action="{{ $p->exists ? route('kelola.products.update', $p) : route('kelola.products.store') }}" class="d-flex flex-wrap gap-2 flex-grow-1">
  @csrf @if ($p->exists) @method('PUT') @endif
  <input name="name" value="{{ $p->name }}" placeholder="Nama produk baru" class="form-control w-auto" required>
  <select name="category" class="form-select w-auto">@foreach (['pempek', 'tekwan', 'frozen'] as $c)<option @selected($p->category === $c)>{{ $c }}</option>@endforeach</select>
  <input type="number" name="price" value="{{ $p->price }}" step="any" placeholder="Harga" class="form-control w-auto" required>
  <input name="description" value="{{ $p->description }}" placeholder="Deskripsi" class="form-control w-auto">
  <input type="file" name="photo" accept="image/*" class="form-control w-auto">
  <label class="align-self-center"><input type="checkbox" name="is_active" value="1" @checked($p->is_active)> Aktif</label>
  <button class="btn btn-primary">{{ $p->exists ? 'Simpan' : 'Tambah' }}</button>
</form>
@if ($p->exists)<form method="POST" action="{{ route('kelola.products.destroy', $p) }}">@csrf @method('DELETE')<button class="btn btn-outline-danger">Hapus</button></form>@endif
</div>
@endforeach

<h5 class="mt-4">Batch PO</h5>
<form method="POST" action="{{ route('kelola.batches.store') }}" class="card card-body mb-2">
  @csrf
  <input name="name" class="form-control mb-2" placeholder="Nama batch" required>
  <label>Buka <input type="datetime-local" name="open_at" class="form-control" required></label>
  <label>Tutup <input type="datetime-local" name="close_at" class="form-control" required></label>
  <label>Tanggal kirim <input type="date" name="delivery_date" class="form-control" required></label>
  @foreach ($products->where('is_active', true) as $p)<label>Kuota {{ $p->name }} <input type="number" min="0" name="quota[{{ $p->id }}]" class="form-control"></label>@endforeach
  <button class="btn btn-primary mt-2">Buat Batch</button>
</form>
@foreach ($batches as $b)
<form method="POST" action="{{ route('kelola.batches.toggle', $b) }}" class="mb-1">@csrf @method('PATCH')
  {{ $b->name }} ({{ $b->open_at->format('d/m') }}–{{ $b->close_at->format('d/m') }}) <button class="btn btn-sm btn-outline-secondary">{{ $b->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
</form>
@endforeach

<h5 class="mt-4">Zona Kirim</h5>
<p>@foreach ($zones as $z) {{ $z->name }}: Rp {{ number_format($z->fee, 0, ',', '.') }}; @endforeach</p>
<form method="POST" action="{{ route('kelola.zones.store') }}" class="d-flex gap-2">
  @csrf
  <input name="name" class="form-control" placeholder="Zona" required>
  <select name="type" class="form-select"><option value="lokal">Lokal</option><option value="luar_kota">Luar kota</option></select>
  <input type="number" name="fee" class="form-control" placeholder="Ongkir" required>
  <button class="btn btn-primary">Tambah</button>
</form>

<h5 class="mt-4">Pesanan</h5>
<div class="table-responsive"><table class="table table-bordered bg-white">
<tr><th>Kode</th><th>Pemesan</th><th>Total</th><th>Bukti</th><th>Status</th></tr>
@foreach ($orders as $o)
<tr>
  <td><a href="{{ route('katalog.status', $o) }}">{{ $o->code }}</a></td>
  <td>{{ $o->customer_name }}<br>{{ $o->phone }}</td>
  <td>Rp {{ number_format($o->total, 0, ',', '.') }}</td>
  <td>@if ($o->payment_proof_path)<a href="{{ route('kelola.orders.proof', $o) }}">Unduh</a>@else - @endif</td>
  <td><form method="POST" action="{{ route('kelola.orders.status', $o) }}">@csrf @method('PATCH')
    <select name="status" class="form-select" onchange="this.form.submit()">@foreach (\App\Models\Order::STATUSES as $s)<option value="{{ $s }}" @selected($o->status === $s)>{{ Str::headline($s) }}</option>@endforeach</select>
  </form></td>
</tr>
@endforeach
</table></div>
@endsection
