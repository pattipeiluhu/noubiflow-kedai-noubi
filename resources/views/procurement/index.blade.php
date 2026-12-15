<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Noubiflow — Procurement & Inventory Kedai Noubi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container-fluid px-4">
        <span class="navbar-brand fw-semibold">Noubiflow · Procurement & Inventory (Kedai Noubi)</span>
        <span class="badge text-bg-secondary">Branch: fitur-stok-procurement</span>
    </div>
</nav>

<div class="container-fluid px-4 pb-5">
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <div class="fw-semibold mb-1">Periksa kembali inputan kamu:</div>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FORM AKSI CEPAT --}}
    <div class="row g-4 mb-4">
        {{-- 1. Tambah Supplier / Nelayan Lokal --}}
        <div class="col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-header fw-semibold">Tambah Supplier / Nelayan Lokal</div>
                <div class="card-body">
                    <form action="{{ route('procurement.suppliers.store') }}" method="POST">
                        @csrf
                        <div class="mb-2">
                            <label class="form-label">Nama Supplier / Nelayan</label>
                            <input type="text" name="name" class="form-control" required placeholder="Contoh: Nelayan Kenjeran - Pak Budi">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Tipe</label>
                            <select name="supplier_type" class="form-select" required>
                                <option value="nelayan_lokal">Nelayan Lokal</option>
                                <option value="supplier_umum">Supplier Umum</option>
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">No. Telepon</label>
                            <input type="text" name="phone" class="form-control" placeholder="0812xxxxxxxx">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Alamat</label>
                            <textarea name="address" rows="2" class="form-control"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Catatan</label>
                            <input type="text" name="notes" class="form-control" placeholder="Pasokan ikan segar, sagu, dll.">
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Simpan Supplier</button>
                    </form>
                </div>
            </div>
        </div>

        {{-- 2. Tambah Bahan Baku --}}
        <div class="col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-header fw-semibold">Tambah Bahan Baku</div>
                <div class="card-body">
                    <form action="{{ route('procurement.raw-materials.store') }}" method="POST">
                        @csrf
                        <div class="row g-2 mb-2">
                            <div class="col-5">
                                <label class="form-label">Kode</label>
                                <input type="text" name="code" class="form-control" required placeholder="BB-003">
                            </div>
                            <div class="col-7">
                                <label class="form-label">Satuan</label>
                                <input type="text" name="unit" class="form-control" required value="kg">
                            </div>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Nama Bahan Baku</label>
                            <input type="text" name="name" class="form-control" required placeholder="Contoh: Bawang Putih">
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label">Safety Stock</label>
                                <input type="number" step="0.01" min="0" name="safety_stock" class="form-control" required value="2">
                            </div>
                            <div class="col-6">
                                <label class="form-label">Reorder Point</label>
                                <input type="number" step="0.01" min="0" name="reorder_point" class="form-control" required value="5">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-success w-100">Simpan Bahan Baku</button>
                    </form>
                </div>
            </div>
        </div>

        {{-- 3. Pemakaian Stok FIFO --}}
        <div class="col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-header fw-semibold">Catat Pemakaian Stok (FIFO)</div>
                <div class="card-body">
                    <form action="{{ route('procurement.stock.consume-fifo') }}" method="POST">
                        @csrf
                        <div class="mb-2">
                            <label class="form-label">Bahan Baku</label>
                            <select name="raw_material_id" class="form-select" required>
                                <option value="">-- Pilih Bahan Baku --</option>
                                @foreach ($rawMaterials as $rm)
                                    <option value="{{ $rm->id }}">
                                        {{ $rm->code }} - {{ $rm->name }} (Sisa: {{ number_format($rm->current_stock, 2) }} {{ $rm->unit }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Jumlah Dipakai</label>
                            <input type="number" step="0.01" min="0.01" name="qty_used" class="form-control" required placeholder="Contoh: 2.5">
                        </div>
                        <button type="submit" class="btn btn-warning w-100">Proses Pemakaian FIFO</button>
                    </form>
                    <hr>
                    <div class="small text-muted">
                        <strong>Daftar Supplier ({{ $suppliers->count() }}):</strong>
                        <ul class="mb-0 mt-1">
                            @foreach ($suppliers as $sup)
                                <li>{{ $sup->name }} <span class="badge text-bg-light border">{{ $sup->supplier_type }}</span></li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- FORM PEMBELIAN + UPLOAD NOTA SUPPLIER --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header fw-semibold">Catat Pembelian Bahan Baku & Upload Nota Supplier</div>
        <div class="card-body">
            <form action="{{ route('procurement.purchases.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">No. Nota / Invoice</label>
                        <input type="text" name="invoice_number" class="form-control" required placeholder="INV-NB-20261215-03">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Supplier / Nelayan</label>
                        <select name="supplier_id" class="form-select" required>
                            <option value="">-- Pilih Supplier --</option>
                            @foreach ($suppliers as $sup)
                                <option value="{{ $sup->id }}">{{ $sup->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Tanggal Pembelian</label>
                        <input type="date" name="purchase_date" class="form-control" required value="{{ date('Y-m-d') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">File Nota (PDF/JPG/PNG, maks 5MB)</label>
                        <input type="file" name="receipt" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Bahan Baku</label>
                        <select name="raw_material_id" class="form-select" required>
                            <option value="">-- Pilih Bahan Baku --</option>
                            @foreach ($rawMaterials as $rm)
                                <option value="{{ $rm->id }}">{{ $rm->code }} - {{ $rm->name }} ({{ $rm->unit }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Kode Batch Baru</label>
                        <input type="text" name="batch_code" class="form-control" required placeholder="BATCH-TNG-002">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Jumlah (Qty)</label>
                        <input type="number" step="0.01" min="0.01" name="qty" class="form-control" required placeholder="10">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Harga / Satuan (Rp)</label>
                        <input type="number" step="0.01" min="0" name="unit_cost" class="form-control" required placeholder="45000">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Tgl Kedaluwarsa</label>
                        <input type="date" name="expired_date" class="form-control">
                    </div>

                    <div class="col-md-9">
                        <label class="form-label">Catatan Pembelian</label>
                        <input type="text" name="notes" class="form-control" placeholder="Opsional">
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-dark w-100">Simpan Pembelian & Batch</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- TABEL 1: STOK BAHAN BAKU --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header fw-semibold">Ringkasan Stok Bahan Baku</div>
        <div class="card-body">
            <div class="table-responsive">
                <table id="tableRawMaterials" class="table table-striped table-bordered align-middle">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama Bahan Baku</th>
                            <th>Satuan</th>
                            <th>Stok Aktif</th>
                            <th>Reorder Point</th>
                            <th>Safety Stock</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rawMaterials as $rm)
                            <tr>
                                <td>{{ $rm->code }}</td>
                                <td>{{ $rm->name }}</td>
                                <td>{{ $rm->unit }}</td>
                                <td class="fw-semibold">{{ number_format($rm->current_stock, 2) }}</td>
                                <td>{{ number_format($rm->reorder_point, 2) }}</td>
                                <td>{{ number_format($rm->safety_stock, 2) }}</td>
                                <td>
                                    @if ($rm->is_below_safety_stock)
                                        <span class="badge text-bg-danger">Di Bawah Safety Stock</span>
                                    @elseif ($rm->is_low_stock)
                                        <span class="badge text-bg-warning">Perlu Reorder</span>
                                    @else
                                        <span class="badge text-bg-success">Aman</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- TABEL 2: RIWAYAT PEMBELIAN & UNDUH NOTA --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header fw-semibold">Riwayat Pembelian & Nota Supplier</div>
        <div class="card-body">
            <div class="table-responsive">
                <table id="tablePurchases" class="table table-striped table-bordered align-middle">
                    <thead>
                        <tr>
                            <th>No. Nota</th>
                            <th>Tanggal</th>
                            <th>Supplier / Nelayan</th>
                            <th>Total (Rp)</th>
                            <th>File Nota</th>
                            <th>Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($purchases as $purchase)
                            <tr>
                                <td>{{ $purchase->invoice_number }}</td>
                                <td>{{ $purchase->purchase_date?->format('Y-m-d') }}</td>
                                <td>{{ $purchase->supplier?->name }}</td>
                                <td>Rp {{ number_format($purchase->total_amount, 0, ',', '.') }}</td>
                                <td>
                                    @if ($purchase->receipt_path)
                                        <a href="{{ route('procurement.purchases.receipt.download', $purchase) }}" class="btn btn-sm btn-outline-primary">
                                            Unduh ({{ $purchase->receipt_original_name ?? 'Nota' }})
                                        </a>
                                    @else
                                        <span class="text-muted small">Tidak ada nota</span>
                                    @endif
                                </td>
                                <td>{{ $purchase->notes ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- TABEL 3: BATCH STOK FIFO --}}
    <div class="card shadow-sm">
        <div class="card-header fw-semibold">Daftar Batch Stok (Urutan FIFO: Tanggal Masuk Terlama)</div>
        <div class="card-body">
            <div class="table-responsive">
                <table id="tableBatches" class="table table-striped table-bordered align-middle">
                    <thead>
                        <tr>
                            <th>Kode Batch</th>
                            <th>Bahan Baku</th>
                            <th>Tgl Masuk</th>
                            <th>Tgl Kedaluwarsa</th>
                            <th>Qty Awal</th>
                            <th>Sisa Stok</th>
                            <th>Harga / Satuan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($batches as $batch)
                            <tr>
                                <td>{{ $batch->batch_code }}</td>
                                <td>{{ $batch->rawMaterial?->name }}</td>
                                <td>{{ $batch->received_date?->format('Y-m-d') }}</td>
                                <td>{{ $batch->expired_date?->format('Y-m-d') ?? '-' }}</td>
                                <td>{{ number_format($batch->initial_qty, 2) }}</td>
                                <td class="fw-semibold">{{ number_format($batch->remaining_qty, 2) }}</td>
                                <td>Rp {{ number_format($batch->unit_cost, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script>
    $(function () {
        $('#tableRawMaterials').DataTable();
        $('#tablePurchases').DataTable();
        $('#tableBatches').DataTable({
            order: [[2, 'asc']]
        });
    });
</script>
</body>
</html>