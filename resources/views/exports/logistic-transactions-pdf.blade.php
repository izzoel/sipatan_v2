<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Transaksi Logistik</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
            line-height: 1.4;
            color: #333;
        }
        h1 {
            text-align: center;
            color: #10B981;
            margin-bottom: 5px;
            font-size: 18px;
        }
        .subtitle {
            text-align: center;
            color: #666;
            font-size: 12px;
            margin-bottom: 20px;
        }
        .header-info {
            text-align: center;
            margin-bottom: 20px;
            color: #888;
            font-size: 9px;
        }
        .summary-box {
            background-color: #f0fdf4;
            border: 1px solid #10B981;
            border-radius: 5px;
            padding: 15px;
            margin-bottom: 20px;
        }
        .summary-title {
            font-weight: bold;
            color: #10B981;
            margin-bottom: 10px;
            font-size: 12px;
        }
        .summary-grid {
            display: table;
            width: 100%;
        }
        .summary-item {
            display: table-cell;
            width: 25%;
            text-align: center;
            padding: 5px;
        }
        .summary-value {
            font-size: 18px;
            font-weight: bold;
            color: #10B981;
        }
        .summary-label {
            font-size: 9px;
            color: #666;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            padding: 6px 4px;
            text-align: left;
            border: 1px solid #ddd;
            font-size: 9px;
        }
        th {
            background-color: #10B981;
            color: white;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #f0fdf4;
        }
        .type-in {
            color: #10B981;
            font-weight: bold;
        }
        .type-out {
            color: #EF4444;
            font-weight: bold;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 9px;
            color: #999;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        .page-break {
            page-break-after: always;
        }
    </style>
</head>
<body>
    <h1>LAPORAN TRANSAKSI LOGISTIK</h1>
    <div class="subtitle">Badan Penanggulangan Bencana Daerah</div>
    <div class="header-info">
        Dicetak pada: {{ date('d F Y, H:i:s') }} WIB
    </div>

    @php
        $totalIn = $transactions->where('type', 'in')->count();
        $totalOut = $transactions->where('type', 'out')->count();
        $totalQtyIn = $transactions->where('type', 'in')->sum(fn ($t) => $t->items->sum('quantity'));
        $totalQtyOut = $transactions->where('type', 'out')->sum(fn ($t) => $t->items->sum('quantity'));
        $totalAmount = $transactions->sum(fn ($t) => $t->items->sum('total_price'));
    @endphp

    <div class="summary-box">
        <div class="summary-title">RINGKASAN DATA</div>
        <table style="border: none; margin: 0;">
            <tr style="background: transparent;">
                <td style="border: none; width: 25%; text-align: center;">
                    <div class="summary-value">{{ $transactions->count() }}</div>
                    <div class="summary-label">Total Transaksi</div>
                </td>
                <td style="border: none; width: 25%; text-align: center;">
                    <div class="summary-value" style="color: #10B981;">{{ $totalIn }}</div>
                    <div class="summary-label">Transaksi Masuk</div>
                </td>
                <td style="border: none; width: 25%; text-align: center;">
                    <div class="summary-value" style="color: #EF4444;">{{ $totalOut }}</div>
                    <div class="summary-label">Transaksi Keluar</div>
                </td>
                <td style="border: none; width: 25%; text-align: center;">
                    <div class="summary-value" style="font-size: 14px;">Rp {{ number_format($totalAmount, 0, ',', '.') }}</div>
                    <div class="summary-label">Total Nilai</div>
                </td>
            </tr>
        </table>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 4%;">No</th>
                <th style="width: 6%;">Jenis</th>
                <th style="width: 20%;">Barang</th>
                <th style="width: 5%;">Qty</th>
                <th style="width: 10%;">Total Harga</th>
                <th style="width: 10%;">NIK</th>
                <th style="width: 15%;">Alamat</th>
                <th style="width: 10%;">No HP</th>
                <th style="width: 10%;">Dibuat Oleh</th>
                <th style="width: 10%;">Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $index => $transaction)
                @php
                    $items = $transaction->items;
                    $itemNames = $items->map(fn ($item) => $item->logisticsItem->name ?? '-')->implode(', ');
                    $totalQty = $items->sum('quantity');
                    $totalPrice = $items->sum('total_price');
                @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center {{ $transaction->type === 'in' ? 'type-in' : 'type-out' }}">
                        {{ $transaction->type === 'in' ? 'MASUK' : 'KELUAR' }}
                    </td>
                    <td>{{ \Illuminate\Support\Str::limit($itemNames, 40) }}</td>
                    <td class="text-center">{{ $totalQty }}</td>
                    <td class="text-right">Rp {{ number_format($totalPrice, 0, ',', '.') }}</td>
                    <td>{{ $transaction->nik ?? '-' }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($transaction->alamat_lengkap ?? '-', 30) }}</td>
                    <td>{{ $transaction->no_hp ?? '-' }}</td>
                    <td>{{ $transaction->creator->name ?? '-' }}</td>
                    <td class="text-center">{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="text-center">Tidak ada data transaksi</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Dokumen ini digenerate secara otomatis oleh sistem BPBD</p>
        <p>&copy; {{ date('Y') }} Badan Penanggulangan Bencana Daerah. All rights reserved.</p>
    </div>
</body>
</html>
