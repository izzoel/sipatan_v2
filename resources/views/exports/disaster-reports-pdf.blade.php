<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Bencana</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 10px;
            line-height: 1.6;
            color: #333;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 3px solid #4472C4;
        }

        .header h1 {
            font-size: 20px;
            color: #4472C4;
            margin-bottom: 5px;
        }

        .header h2 {
            font-size: 16px;
            color: #666;
            font-weight: normal;
        }

        .header .info {
            font-size: 9px;
            color: #888;
            margin-top: 10px;
        }

        .summary-box {
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            padding: 15px;
            margin-bottom: 20px;
        }

        .summary-box h3 {
            font-size: 12px;
            color: #4472C4;
            margin-bottom: 10px;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
        }

        .summary-item {
            text-align: center;
            padding: 10px;
            background: white;
            border-radius: 3px;
            border: 1px solid #dee2e6;
        }

        .summary-item .label {
            font-size: 8px;
            color: #666;
            text-transform: uppercase;
        }

        .summary-item .value {
            font-size: 14px;
            font-weight: bold;
            color: #4472C4;
            margin-top: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th {
            background-color: #4472C4;
            color: white;
            padding: 10px 8px;
            text-align: left;
            font-size: 9px;
            font-weight: bold;
            border: 1px solid #356bb3;
        }

        td {
            padding: 8px;
            border: 1px solid #dee2e6;
            font-size: 9px;
        }

        tr:nth-child(even) {
            background-color: #f8f9fa;
        }

        tr:hover {
            background-color: #e9ecef;
        }

        .status-badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 8px;
            font-weight: bold;
            text-align: center;
        }

        .status-sent { background-color: #6c757d; color: white; }
        .status-accepted { background-color: #28a745; color: white; }
        .status-otw { background-color: #007bff; color: white; }
        .status-process { background-color: #ffc107; color: #000; }
        .status-finish { background-color: #17a2b8; color: white; }

        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 8px;
            color: #888;
            padding-top: 15px;
            border-top: 1px solid #dee2e6;
        }

        .page-break {
            page-break-after: always;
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
        <h1>LAPORAN DATA BENCANA</h1>
        <h2>BADAN PENANGGULANGAN BENCANA DAERAH</h2>
        <div class="info">
            Dicetak pada: {{ date('d F Y, H:i:s') }} WIB
        </div>
    </div>

    <div class="summary-box">
        <h3>Ringkasan Data</h3>
        <div class="summary-grid">
            <div class="summary-item">
                <div class="label">Total Laporan</div>
                <div class="value">{{ $reports->count() }}</div>
            </div>
            <div class="summary-item">
                <div class="label">Terkirim</div>
                <div class="value">{{ $reports->where('status', 'sent')->count() }}</div>
            </div>
            <div class="summary-item">
                <div class="label">Dalam Proses</div>
                <div class="value">{{ $reports->whereIn('status', ['accepted', 'otw', 'process'])->count() }}</div>
            </div>
            <div class="summary-item">
                <div class="label">Selesai</div>
                <div class="value">{{ $reports->where('status', 'finish')->count() }}</div>
            </div>
        </div>
    </div>

    @if($reports->count() > 0)
        <table>
            <thead>
                <tr>
                    <th style="width: 3%;">No</th>
                    <th style="width: 12%;">Judul</th>
                    <th style="width: 8%;">Kategori</th>
                    <th style="width: 10%;">Pelapor</th>
                    <th style="width: 15%;">Deskripsi</th>
                    <th style="width: 10%;">Lokasi</th>
                    <th style="width: 6%;">Jarak</th>
                    <th style="width: 8%;">Status</th>
                    <th style="width: 8%;">Tim</th>
                    <th style="width: 10%;">Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($reports as $index => $report)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td><strong>{{ $report->title }}</strong></td>
                    <td>{{ $report->category ? $report->category->name : '-' }}</td>
                    <td>
                        {{ $report->user ? $report->user->name : '-' }}<br>
                        <small style="color: #666;">{{ $report->user ? $report->user->phone : '' }}</small>
                    </td>
                    <td style="font-size: 8px;">{{ Str::limit($report->description, 100) }}</td>
                    <td>{{ $report->location_name }}</td>
                    <td>{{ $report->distance }} KM</td>
                    <td>
                        <span class="status-badge status-{{ $report->status }}">
                            @switch($report->status)
                                @case('sent') Terkirim @break
                                @case('accepted') Diterima @break
                                @case('otw') Dalam Perjalanan @break
                                @case('process') Dalam Proses @break
                                @case('finish') Selesai @break
                                @default {{ ucfirst($report->status) }}
                            @endswitch
                        </span>
                    </td>
                    <td>
                        {{ $report->tim ? $report->tim->name : '-' }}<br>
                        <small style="color: #666;">Admin: {{ $report->admin ? $report->admin->name : '-' }}</small>
                    </td>
                    <td style="font-size: 8px;">
                        {{ $report->created_at->format('d/m/Y') }}<br>
                        {{ $report->created_at->format('H:i') }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="no-data">
            Tidak ada data laporan bencana yang tersedia.
        </div>
    @endif

    <div class="footer">
        <p>Dokumen ini digenerate secara otomatis oleh sistem BPBD Disaster Report</p>
        <p>© {{ date('Y') }} Badan Penanggulangan Bencana Daerah. All rights reserved.</p>
    </div>
</body>
</html>
