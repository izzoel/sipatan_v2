<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Hasil Penilaian Pasca Bencana</title>
    <style>
        @page {
            margin: 20px;
        }
        body {
            font-family: 'Arial', sans-serif;
            font-size: 10px;
            margin: 0;
            padding: 0;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header h2 {
            margin: 5px 0;
            font-size: 16px;
            font-weight: bold;
        }
        .header p {
            margin: 3px 0;
            font-size: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        table th {
            background-color: #4472C4;
            color: white;
            font-weight: bold;
            padding: 8px 5px;
            text-align: left;
            border: 1px solid #000;
            font-size: 9px;
        }
        table td {
            padding: 6px 5px;
            border: 1px solid #ddd;
            font-size: 9px;
        }
        table tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .summary {
            margin-top: 15px;
            padding: 10px;
            background-color: #f0f0f0;
            border: 1px solid #ccc;
        }
        .summary h3 {
            margin: 0 0 10px 0;
            font-size: 12px;
        }
        .summary-item {
            margin: 5px 0;
            font-size: 10px;
        }
        .summary-item.total {
            font-weight: bold;
            font-size: 11px;
            margin-top: 10px;
            padding-top: 10px;
            border-top: 2px solid #000;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 8px;
        }
        .badge-danger {
            background-color: #dc3545;
            color: white;
        }
        .badge-warning {
            background-color: #ffc107;
            color: black;
        }
        .badge-success {
            background-color: #28a745;
            color: white;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN HASIL PENILAIAN PASCA BENCANA</h2>
        <p>Tanggal Export: {{ $exportDate }}</p>
        <p>Total Data: {{ $assessments->count() }} penilaian</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="3%" class="text-center">No</th>
                <th width="15%">Laporan</th>
                <th width="10%">Sektor</th>
                <th width="12%">Indikator</th>
                <th width="15%">Sub-Indikator</th>
                <th width="8%" class="text-center">Tipe</th>
                <th width="7%" class="text-center">Status</th>
                <th width="12%" class="text-right">Nilai (Rp)</th>
                <th width="18%">Catatan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($assessments as $index => $assessment)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $assessment->postDisasterReport?->report_title ?? '-' }}</td>
                <td>{{ $assessment->postDisasterReport?->sector?->name ?? '-' }}</td>
                <td>{{ $assessment->indicator?->component ?? '-' }}</td>
                <td>
                    @if($assessment->sub_indicator_ids && is_array($assessment->sub_indicator_ids))
                        @php
                            $subIndicators = \App\Models\DamageSubIndicator::whereIn('id', $assessment->sub_indicator_ids)->pluck('name')->toArray();
                        @endphp
                        {{ implode(', ', $subIndicators) }}
                    @else
                        -
                    @endif
                </td>
                <td class="text-center">
                    <span class="badge {{ $assessment->measurement_type === 'kerusakan' ? 'badge-danger' : 'badge-warning' }}">
                        {{ ucfirst($assessment->measurement_type) }}
                    </span>
                </td>
                <td class="text-center">
                    <span class="badge {{ $assessment->is_checked ? 'badge-success' : '' }}">
                        {{ $assessment->is_checked ? 'Ya' : 'Tidak' }}
                    </span>
                </td>
                <td class="text-right">{{ number_format($assessment->value ?? 0, 0, ',', '.') }}</td>
                <td>{{ Str::limit($assessment->notes ?? '-', 50) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="summary">
        <h3>RINGKASAN NILAI</h3>
        <div class="summary-item">
            Total Nilai Kerusakan: <strong>Rp {{ number_format($totalDamage, 0, ',', '.') }}</strong>
        </div>
        <div class="summary-item">
            Total Nilai Kerugian: <strong>Rp {{ number_format($totalLoss, 0, ',', '.') }}</strong>
        </div>
        <div class="summary-item total">
            TOTAL KESELURUHAN: <strong>Rp {{ number_format($grandTotal, 0, ',', '.') }}</strong>
        </div>
    </div>
</body>
</html>
