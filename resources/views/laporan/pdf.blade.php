<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Arus Kas — NoubiFlow</title>
    <style>
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 12px;
            color: #1f2937;
            margin: 24px;
        }
        h1 {
            font-size: 18px;
            margin: 0 0 4px;
        }
        .meta {
            color: #6b7280;
            font-size: 11px;
            margin-bottom: 16px;
        }
        .summary {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }
        .summary td {
            border: 1px solid #d1d5db;
            padding: 8px 10px;
            width: 33.33%;
        }
        .label {
            font-size: 10px;
            color: #6b7280;
            text-transform: uppercase;
        }
        .value {
            font-size: 14px;
            font-weight: bold;
            margin-top: 2px;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
        }
        .table th, .table td {
            border: 1px solid #d1d5db;
            padding: 6px 8px;
            text-align: left;
        }
        .table th {
            background: #f3f4f6;
            font-size: 11px;
        }
        .text-end {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom: 12px;">
        <button onclick="window.print()">Cetak / Simpan PDF</button>
    </div>

    <h1>Laporan Arus Kas — NoubiFlow</h1>
    <div class="meta">Dicetak pada: {{ now()->format('Y-m-d H:i') }}</div>

    <table class="summary">
        <tr>
            <td>
                <div class="label">Total Inflow</div>
                <div class="value">Rp {{ number_format($totalInflow, 0, ',', '.') }}</div>
            </td>
            <td>
                <div class="label">Total Outflow</div>
                <div class="value">Rp {{ number_format($totalOutflow, 0, ',', '.') }}</div>
            </td>
            <td>
                <div class="label">Net Cash Flow</div>
                <div class="value">Rp {{ number_format($netCashFlow, 0, ',', '.') }}</div>
            </td>
        </tr>
    </table>

    <table class="table">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Kode Ref</th>
                <th class="text-center">PO ID</th>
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
                    <td>{{ $flow->reference_code }}</td>
                    <td class="text-center">{{ $flow->purchase_id ?? '-' }}</td>
                    <td>{{ strtoupper($flow->type) }}</td>
                    <td>{{ $flow->category }}</td>
                    <td class="text-end">Rp {{ number_format($flow->amount, 0, ',', '.') }}</td>
                    <td>{{ $flow->notes ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Tidak ada data arus kas pada filter ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
