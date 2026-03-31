<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Checklist Kerusakan - {{ $report->report_title }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
            margin: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 3px solid #4472C4;
        }

        .header h1 {
            margin: 0;
            padding: 0;
            font-size: 24px;
            color: #4472C4;
            text-transform: uppercase;
        }

        .header h2 {
            margin: 5px 0 0 0;
            padding: 0;
            font-size: 16px;
            color: #666;
            font-weight: normal;
        }

        .info-section {
            margin-bottom: 20px;
            background-color: #f5f5f5;
            padding: 15px;
            border-radius: 5px;
        }

        .info-row {
            margin-bottom: 8px;
            display: flex;
        }

        .info-label {
            font-weight: bold;
            width: 150px;
            display: inline-block;
        }

        .info-value {
            display: inline-block;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        thead {
            background-color: #4472C4;
            color: white;
        }

        th {
            padding: 10px;
            text-align: left;
            font-weight: bold;
            border: 1px solid #ddd;
        }

        td {
            padding: 8px;
            border: 1px solid #ddd;
            vertical-align: top;
        }

        tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tbody tr:hover {
            background-color: #f0f0f0;
        }

        .badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 3px;
            font-size: 11px;
            font-weight: bold;
            text-align: center;
        }

        .badge-ringan {
            background-color: #d4edda;
            color: #155724;
        }

        .badge-sedang {
            background-color: #fff3cd;
            color: #856404;
        }

        .badge-berat {
            background-color: #f8d7da;
            color: #721c24;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .total-row {
            background-color: #e7e6e6;
            font-weight: bold;
            font-size: 14px;
        }

        .total-row td {
            padding: 12px;
            border-top: 2px solid #4472C4;
        }

        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            text-align: center;
            font-size: 10px;
            color: #666;
        }

        .no-data {
            text-align: center;
            padding: 40px;
            color: #999;
            font-style: italic;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Checklist Kerusakan</h1>
        <h2>Laporan Pasca Bencana</h2>
    </div>

    <div class="info-section">
        <div class="info-row">
            <span class="info-label">Judul Laporan:</span>
            <span class="info-value">{{ $report->report_title }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Kategori Bencana:</span>
            <span class="info-value">{{ $report->disasterCategory->name ?? '-' }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Sektor:</span>
            <span class="info-value">{{ $report->sector->name ?? '-' }}</span>
        </div>
        @if($report->subsector)
        <div class="info-row">
            <span class="info-label">Subsektor:</span>
            <span class="info-value">{{ $report->subsector->name }}</span>
        </div>
        @endif
        <div class="info-row">
            <span class="info-label">Lokasi:</span>
            <span class="info-value">{{ $report->village->name ?? '-' }}, {{ $report->subdistrict->name ?? '-' }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Pemilik:</span>
            <span class="info-value">{{ $report->owner_name }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Tanggal Export:</span>
            <span class="info-value">{{ date('d F Y, H:i') }} WIB</span>
        </div>
    </div>

    @if($damageDetails->count() > 0)
    <table>
        <thead>
            <tr>
                <th width="5%" class="text-center">No</th>
                <th width="20%">Komponen</th>
                <th width="12%">Sektor</th>
                <th width="12%">Subsektor</th>
                <th width="15%" class="text-center">Tingkat Kerusakan</th>
                <th width="15%" class="text-right">Nilai Kerusakan</th>
                <th width="21%">Catatan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($damageDetails as $index => $detail)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $detail->damageIndicator->component }}</td>
                <td>{{ $detail->damageIndicator->sector->name ?? '-' }}</td>
                <td>{{ $detail->damageIndicator->subsector->name ?? '-' }}</td>
                <td class="text-center">
                    <span class="badge badge-{{ $detail->damage_level }}">
                        {{ strtoupper($detail->damage_level) }}
                    </span>
                </td>
                <td class="text-right">
                    Rp {{ number_format($detail->total_damage_value, 0, ',', '.') }}
                </td>
                <td>{{ $detail->notes ?? '-' }}</td>
            </tr>
            @endforeach

            <tr class="total-row">
                <td colspan="5" class="text-right">TOTAL NILAI KERUSAKAN</td>
                <td class="text-right">Rp {{ number_format($totalDamage, 0, ',', '.') }}</td>
                <td></td>
            </tr>
        </tbody>
    </table>
    @else
    <div class="no-data">
        Belum ada data checklist kerusakan untuk laporan ini.
    </div>
    @endif

    <div class="footer">
        <p>Dokumen ini digenerate secara otomatis oleh sistem BPBD Disaster Report</p>
        <p>Dicetak pada: {{ date('d F Y, H:i:s') }} WIB</p>
    </div>
</body>
</html>
