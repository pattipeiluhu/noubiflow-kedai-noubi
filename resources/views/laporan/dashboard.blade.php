<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Laporan Arus Kas — NoubiFlow</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h1 class="h3 mb-0">Dashboard Laporan Arus Kas</h1>
            <small class="text-muted">NoubiFlow — Inflow, Outflow &amp; Cash Flow</small>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('laporan.export.excel', request()->query()) }}" class="btn btn-outline-success btn-sm">
                Export Excel (CSV)
            </a>
            <a href="{{ route('laporan.export.pdf', request()->query()) }}" target="_blank" class="btn btn-outline-danger btn-sm">
                Export PDF
            </a>
            <a href="{{ route('laporan.dashboard') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
        </div>
    </div>

    {{-- Notifikasi --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Input Arus Kas Manual --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h2 class="h6 mb-3">Catat Arus Kas Manual</h2>
            <form method="POST" action="{{ route('laporan.cash-flows.store') }}" class="row g-3">
                @csrf
                <div class="col-md-2">
                    <label class="form-label">Kode Ref</label>
                    <input type="text" name="reference_code" value="{{ old('reference_code') }}" class="form-control" placeholder="MAN-001" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Tanggal</label>
                    <input type="date" name="transaction_date" value="{{ old('transaction_date', date('Y-m-d')) }}" class="form-control" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Tipe</label>
                    <select name="type" class="form-select" required>
                        <option value="inflow" @selected(old('type') === 'inflow')>Inflow</option>
                        <option value="outflow" @selected(old('type') === 'outflow')>Outflow</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Kategori</label>
                    <input type="text" name="category" value="{{ old('category') }}" class="form-control" placeholder="Kas / Operasional" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Nominal (Rp)</label>
                    <input type="number" name="amount" value="{{ old('amount') }}" min="1" step="1" class="form-control" required>
                </div>
                <div class="col-md-2 d-grid align-items-end">
                    <button type="submit" class="btn btn-success">Simpan</button>
                </div>
                <div class="col-12">
                    <input type="text" name="notes" value="{{ old('notes') }}" class="form-control" placeholder="Catatan (opsional)">
                </div>
            </form>
        </div>
    </div>

    {{-- Filter --}}
    <form method="GET" action="{{ route('laporan.dashboard') }}" class="card card-body mb-4 shadow-sm">
        <div class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label">Tanggal Mulai</label>
                <input type="date" name="start_date" value="{{ $startDate }}" class="form-control">
            </div>
            <div class="col-md-3">
                <label class="form-label">Tanggal Akhir</label>
                <input type="date" name="end_date" value="{{ $endDate }}" class="form-control">
            </div>
            <div class="col-md-3">
                <label class="form-label">Tipe Arus Kas</label>
                <select name="type" class="form-select">
                    <option value="">Semua</option>
                    <option value="inflow" @selected($type === 'inflow')>Inflow (Masuk)</option>
                    <option value="outflow" @selected($type === 'outflow')>Outflow (Keluar)</option>
                </select>
            </div>
            <div class="col-md-3 d-grid">
                <button type="submit" class="btn btn-primary">Terapkan Filter</button>
            </div>
        </div>
    </form>

    {{-- KPI --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Total Inflow</div>
                    <div class="h4 text-success mb-0">Rp {{ number_format($totalInflow, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Total Outflow</div>
                    <div class="h4 text-danger mb-0">Rp {{ number_format($totalOutflow, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Net Cash Flow</div>
                    <div class="h4 mb-0">Rp {{ number_format($netCashFlow, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Chart.js --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h2 class="h6 mb-3">Grafik Harian Inflow vs Outflow</h2>
            <canvas id="cashFlowChart" height="90"></canvas>
        </div>
    </div>

    {{-- Tabel Arus Kas --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body table-responsive">
            <table class="table table-striped align-middle mb-0">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Kode Ref</th>
                        <th>Tipe</th>
                        <th>Kategori</th>
                        <th class="text-end">Nominal</th>
                        <th>Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($flows as $flow)
                        <tr>
                            <td>{{ \Illuminate\Support\Carbon::parse($flow->transaction_date)->format('Y-m-d') }}</td>
                            <td><code>{{ $flow->reference_code }}</code></td>
                            <td>
                                <span class="badge {{ $flow->type === 'inflow' ? 'bg-success' : 'bg-danger' }}">
                                    {{ strtoupper($flow->type) }}
                                </span>
                            </td>
                            <td>{{ $flow->category }}</td>
                            <td class="text-end">Rp {{ number_format($flow->amount, 0, ',', '.') }}</td>
                            <td>{{ $flow->notes }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Belum ada data arus kas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Rekap Batch PO & Omset per Menu --}}
    @php
        $batchPoRows = $batchPoRecap ?? collect();
        $menuRevenueRows = $menuRevenueRecap ?? collect();
    @endphp
    <div class="row g-3">
        <div class="col-lg-6">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h2 class="h6 mb-3">Rekap Batch PO (Sinkron Purchases)</h2>
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Purchase ID</th>
                                    <th class="text-center">Jml Trx</th>
                                    <th class="text-end">Total Nominal</th>
                                    <th>Tgl Terakhir</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($batchPoRows as $po)
                                    <tr>
                                        <td>#{{ $po->purchase_id }}</td>
                                        <td class="text-center">{{ $po->total_transaksi }}</td>
                                        <td class="text-end">Rp {{ number_format($po->total_nominal, 0, ',', '.') }}</td>
                                        <td>{{ \Illuminate\Support\Carbon::parse($po->terakhir_transaksi)->format('Y-m-d') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-3">Belum ada data PO tersinkron.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h2 class="h6 mb-3">Rekap Omset per Menu</h2>
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Menu</th>
                                    <th class="text-end">Qty</th>
                                    <th class="text-end">Omset</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($menuRevenueRows as $item)
                                    <tr>
                                        <td>{{ $item->menu_name }}</td>
                                        <td class="text-end">{{ $item->total_qty }}</td>
                                        <td class="text-end">Rp {{ number_format($item->total_omset, 0, ',', '.') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-3">
                                            Tabel transaksi menu belum tersedia di skema saat ini.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const chartRows = @json($chartRows);
    new Chart(document.getElementById('cashFlowChart'), {
        type: 'bar',
        data: {
            labels: chartRows.map(r => r.date),
            datasets: [
                { label: 'Inflow', data: chartRows.map(r => r.inflow), backgroundColor: 'rgba(25, 135, 84, 0.7)' },
                { label: 'Outflow', data: chartRows.map(r => r.outflow), backgroundColor: 'rgba(220, 53, 69, 0.7)' }
            ]
        },
        options: { responsive: true, scales: { y: { beginAtZero: true } } }
    });
</script>
</body>
</html>
