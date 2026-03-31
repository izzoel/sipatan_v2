<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Identifikasi Bencana</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            line-height: 1.6;
        }
        h1 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 10px;
            font-size: 18px;
            font-weight: bold;
        }
        .header-info {
            text-align: center;
            margin-bottom: 20px;
            color: #666;
            font-size: 10px;
        }
        .report-item {
            margin-bottom: 25px;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            page-break-inside: avoid;
            background-color: #fff;
        }
        .report-item h2 {
            color: #3498db;
            font-size: 13px;
            margin: 0 0 12px 0;
            border-bottom: 2px solid #3498db;
            padding-bottom: 5px;
            font-weight: bold;
        }
        .info-row {
            margin: 5px 0;
            line-height: 1.8;
        }
        .label {
            font-weight: bold;
            color: #555;
            display: inline-block;
            width: 140px;
        }
        .value {
            color: #333;
        }
        .section-title {
            font-weight: bold;
            color: #e74c3c;
            margin-top: 12px;
            margin-bottom: 8px;
            font-size: 12px;
            border-bottom: 1px solid #e74c3c;
            padding-bottom: 3px;
        }
        .sub-item {
            margin-left: 15px;
            margin-bottom: 5px;
            padding: 5px;
            background-color: #f8f9fa;
            border-left: 3px solid #3498db;
        }
        .victim-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
            margin-bottom: 10px;
            font-size: 10px;
        }
        .victim-table th {
            background-color: #e74c3c;
            color: white;
            padding: 8px 6px;
            text-align: left;
            font-weight: bold;
            border: 1px solid #c0392b;
        }
        .victim-table td {
            padding: 6px;
            border: 1px solid #ddd;
            vertical-align: top;
        }
        .victim-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .total-victims {
            background-color: #ffe6e6;
            padding: 8px;
            margin-top: 5px;
            border-left: 4px solid #e74c3c;
            font-weight: bold;
            color: #c0392b;
        }
        .damage-item {
            background-color: #fff3cd;
            padding: 5px 10px;
            margin: 3px 0;
            border-left: 3px solid #ffc107;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 9px;
            color: #999;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        .total-loss {
            background-color: #ffebee;
            padding: 10px;
            margin: 10px 0;
            border: 2px solid #c0392b;
            font-weight: bold;
            font-size: 12px;
            color: #c0392b;
            text-align: center;
        }
    </style>
</head>
<body>
    <h1>LAPORAN IDENTIFIKASI BENCANA</h1>
    <div class="header-info">
        Dibuat pada: {{ $generatedAt }}<br>
        Total Laporan: {{ $identifications->count() }}
    </div>

    @foreach($identifications as $index => $item)
    <div class="report-item">
        <h2>{{ $index + 1 }}. {{ $item->disasterReport->title ?? 'N/A' }}</h2>

        <div class="info-row">
            <span class="label">Tanggal:</span>
            <span class="value">{{ $item->date->format('d M Y') }}</span>
        </div>

        @if($item->time)
        <div class="info-row">
            <span class="label">Waktu:</span>
            <span class="value">{{ $item->time->format('H:i') }}</span>
        </div>
        @endif

        <div class="info-row">
            <span class="label">Kategori Bencana:</span>
            <span class="value">{{ $item->disasterCategory->name ?? 'N/A' }}</span>
        </div>

        <div class="info-row">
            <span class="label">Lokasi:</span>
            <span class="value">{{ $item->location_name ?? 'N/A' }}</span>
        </div>

        @if($item->latitude && $item->longitude)
        <div class="info-row">
            <span class="label">Koordinat:</span>
            <span class="value">{{ $item->latitude }}, {{ $item->longitude }}</span>
        </div>
        @endif

        @if($item->cause)
        <div class="info-row">
            <span class="label">Penyebab:</span>
            <span class="value">{{ $item->cause }}</span>
        </div>
        @endif

        @if($item->chronology)
        <div class="info-row">
            <span class="label">Kronologi:</span>
            <span class="value">{{ $item->chronology }}</span>
        </div>
        @endif

        {{-- Disaster Victims from disaster_victims table --}}
        @if($item->disasterVictims && $item->disasterVictims->count() > 0)
        <div class="section-title">Data Korban per Kartu Keluarga (KK)</div>
        <table class="victim-table">
            <thead>
                <tr>
                    <th style="width: 15%;">No. KK</th>
                    <th style="width: 10%;">Jumlah Jiwa</th>
                    <th style="width: 20%;">Kepala Keluarga</th>
                    <th style="width: 30%;">Alamat</th>
                    <th style="width: 12%;">No. HP</th>
                    <th style="width: 13%;">Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @php $totalJiwa = 0; @endphp
                @foreach($item->disasterVictims as $victim)
                <tr>
                    <td>{{ $victim->nomor_kk }}</td>
                    <td style="text-align: center;">{{ $victim->jumlah_jiwa }}</td>
                    <td>{{ $victim->nama_kepala_keluarga ?? '-' }}</td>
                    <td>{{ $victim->alamat ?? '-' }}</td>
                    <td>{{ $victim->no_hp ?? '-' }}</td>
                    <td>{{ $victim->keterangan ?? '-' }}</td>
                </tr>
                @php $totalJiwa += $victim->jumlah_jiwa; @endphp
                @endforeach
            </tbody>
        </table>
        <div class="total-victims">
            Total Korban: {{ $totalJiwa }} jiwa dari {{ $item->disasterVictims->count() }} Kartu Keluarga
        </div>
        @endif

        {{-- Damages Information --}}
        @if(!empty($item->damages) && is_array($item->damages) && count($item->damages) > 0)
        <div class="section-title">Detail Kerusakan</div>
        <table class="victim-table">
            <thead>
                <tr>
                    <th style="width: 40%;">Item Kerusakan</th>
                    <th style="width: 20%;">Kuantitas</th>
                    <th style="width: 40%;">Estimasi Kerugian</th>
                </tr>
            </thead>
            <tbody>
                @foreach($item->damages as $damage)
                <tr>
                    <td>{{ $damage['item'] ?? '-' }}</td>
                    <td style="text-align: center;">{{ $damage['quantity'] ?? 1 }} unit</td>
                    <td style="text-align: right;">Rp {{ number_format($damage['estimated_loss'] ?? 0, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif

        {{-- Total Losses --}}
        <div class="total-loss">
            TOTAL ESTIMASI KERUGIAN: Rp {{ number_format($item->losses ?? 0, 0, ',', '.') }}
        </div>

        @if($item->actions_taken)
        <div class="info-row">
            <span class="label">Tindakan Dilakukan:</span>
            <span class="value">{{ $item->actions_taken }}</span>
        </div>
        @endif

        @if($item->urgent_needs)
        <div class="info-row">
            <span class="label">Kebutuhan Mendesak:</span>
            <span class="value">{{ $item->urgent_needs }}</span>
        </div>
        @endif

        <div class="info-row" style="margin-top: 12px; padding-top: 10px; border-top: 1px solid #eee;">
            <span class="label">Dibuat Oleh:</span>
            <span class="value">{{ $item->creator->name ?? 'N/A' }}</span>
        </div>

        <div class="info-row">
            <span class="label">Dibuat Pada:</span>
            <span class="value">{{ $item->created_at->format('d M Y H:i') }}</span>
        </div>
    </div>
    @endforeach

    <div class="footer">
        BPBD Disaster Report System - Dokumen ini dibuat secara otomatis
    </div>
</body>
</html>
