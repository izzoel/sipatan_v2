<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Tabel Kerusakan dan Kerugian</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 10mm 8mm;
        }
        body {
            font-family: Arial, sans-serif;
            font-size: 8px;
            line-height: 1.2;
        }
        .title {
            text-align: center;
            font-weight: bold;
            font-size: 14px;
            margin-bottom: 5px;
        }
        .subtitle {
            text-align: center;
            font-weight: bold;
            font-size: 12px;
            margin-bottom: 15px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 8px;
        }
        th {
            background-color: #0070C0;
            color: white;
            font-weight: bold;
            padding: 6px 3px;
            text-align: center;
            border: 1px solid #000;
            vertical-align: middle;
        }
        td {
            padding: 4px 3px;
            border: 1px solid #CCCCCC;
            vertical-align: top;
        }
        .sector-row {
            background-color: #F0F0F0;
            font-weight: bold;
        }
        .subsector-row {
            padding-left: 8px;
        }
        .indicator-row {
            padding-left: 16px;
            font-size: 7px;
            color: #333;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .separator-row {
            height: 3px;
            background-color: #F9F9F9;
        }
    </style>
</head>
<body>
    <div class="title">TABEL KERUSAKAN DAN KERUGIAN</div>
    <div class="subtitle">PENGKAJIAN KEBUTUHAN PASCABENCANA - TAHUN {{ now()->year }}</div>

    <table>
        <thead>
            <tr>
                <th style="width: 3%;">No</th>
                <th style="width: 15%;">Sektor/Sub Sektor Kegiatan</th>
                <th style="width: 10%;">Lokasi<br>(Kecamatan/Desa)</th>
                <th style="width: 5%;">Volume<br>RB</th>
                <th style="width: 5%;">Volume<br>RS</th>
                <th style="width: 5%;">Volume<br>RR</th>
                <th style="width: 5%;">Satuan</th>
                <th style="width: 7%;">Harga Satuan<br>(Rp)</th>
                <th style="width: 7%;">Nilai<br>Kerusakan<br>Berat</th>
                <th style="width: 7%;">Nilai<br>Kerusakan<br>Sedang</th>
                <th style="width: 7%;">Nilai<br>Kerusakan<br>Ringan</th>
                <th style="width: 8%;">Nilai<br>Kerusakan<br>(Rp)</th>
                <th style="width: 8%;">Nilai<br>Kerugian<br>(Rp)</th>
                <th style="width: 8%;">Total<br>Kerusakan dan<br>Kerugian</th>
                <th style="width: 10%;">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @php
                $no = 1;
                $groupedBySector = $reports->groupBy('sector_id');
            @endphp

            @foreach($groupedBySector as $sectorId => $sectorReports)
                @php
                    $firstReport = $sectorReports->first();
                    $sectorName = $firstReport->sector->name ?? 'Tidak Ada Sektor';
                @endphp

                {{-- Sector Header Row --}}
                <tr class="sector-row">
                    <td class="text-center">{{ $no++ }}</td>
                    <td colspan="14"><strong>{{ strtoupper($sectorName) }}</strong></td>
                </tr>

                {{-- Reports for this sector --}}
                @foreach($sectorReports as $report)
                    @php
                        // Calculate volumes and values from assessments
                        $volumeRB = 0; $volumeRS = 0; $volumeRR = 0;
                        $nilaiRB = 0; $nilaiRS = 0; $nilaiRR = 0;

                        if ($report->assessments && $report->assessments->count() > 0) {
                            foreach ($report->assessments as $assessment) {
                                if ($assessment->is_checked && $assessment->measurement_type === 'kerusakan') {
                                    $componentCount = $assessment->component_count ?? 0;
                                    $damageWeight = $assessment->damage_weight ?? 0;
                                    $value = $assessment->value ?? 0;

                                    // Kategorisasi berdasarkan bobot kerusakan
                                    if ($damageWeight >= 70) {
                                        $volumeRB += $componentCount;
                                        $nilaiRB += $value;
                                    } elseif ($damageWeight >= 30) {
                                        $volumeRS += $componentCount;
                                        $nilaiRS += $value;
                                    } else {
                                        $volumeRR += $componentCount;
                                        $nilaiRR += $value;
                                    }
                                }
                            }
                        }
                    @endphp

                    <tr>
                        <td></td>
                        <td class="subsector-row">
                            {{ $report->subsector->name ?? $report->facility->name ?? $report->infrastructure->name ?? 'Detail Kerusakan' }}
                        </td>
                        <td>{{ $report->subdistrict->name ?? '-' }} / {{ $report->village->name ?? '-' }}</td>
                        <td class="text-center">{{ $volumeRB > 0 ? $volumeRB : '' }}</td>
                        <td class="text-center">{{ $volumeRS > 0 ? $volumeRS : '' }}</td>
                        <td class="text-center">{{ $volumeRR > 0 ? $volumeRR : '' }}</td>
                        <td class="text-center">{{ $report->unit ?? '-' }}</td>
                        <td class="text-right">{{ $report->unit_price ? number_format($report->unit_price, 0, ',', '.') : '-' }}</td>
                        <td class="text-right">{{ $nilaiRB > 0 ? number_format($nilaiRB, 0, ',', '.') : '' }}</td>
                        <td class="text-right">{{ $nilaiRS > 0 ? number_format($nilaiRS, 0, ',', '.') : '' }}</td>
                        <td class="text-right">{{ $nilaiRR > 0 ? number_format($nilaiRR, 0, ',', '.') : '' }}</td>
                        <td class="text-right">{{ $report->estimated_damage ? number_format($report->estimated_damage, 0, ',', '.') : '-' }}</td>
                        <td class="text-right">{{ $report->estimated_loss ? number_format($report->estimated_loss, 0, ',', '.') : '-' }}</td>
                        <td class="text-right">{{ $report->total_estimated ? number_format($report->total_estimated, 0, ',', '.') : '-' }}</td>
                        <td>{{ $report->notes ?? '' }}</td>
                    </tr>

                    {{-- Assessment sub-rows --}}
                    @if($report->assessments && $report->assessments->count() > 0)
                        @foreach($report->assessments as $assessment)
                            @if($assessment->is_checked && $assessment->indicator)
                                @php
                                    $damageWeight = $assessment->damage_weight ?? 0;
                                    $componentCount = $assessment->component_count ?? 0;
                                    $value = $assessment->value ?? 0;

                                    // Determine damage level
                                    $damageLevel = '';
                                    if ($assessment->measurement_type === 'kerusakan') {
                                        if ($damageWeight >= 70) {
                                            $damageLevel = ' (RB)';
                                        } elseif ($damageWeight >= 30) {
                                            $damageLevel = ' (RS)';
                                        } else {
                                            $damageLevel = ' (RR)';
                                        }
                                    }

                                    // Get sub-indicator names
                                    $subIndicatorNames = '';
                                    if ($assessment->sub_indicator_ids && is_array($assessment->sub_indicator_ids)) {
                                        $subIndicators = \App\Models\DamageSubIndicator::whereIn('id', $assessment->sub_indicator_ids)
                                            ->pluck('name')
                                            ->toArray();
                                        $subIndicatorNames = !empty($subIndicators) ? ' [' . implode(', ', $subIndicators) . ']' : '';
                                    }
                                @endphp

                                <tr>
                                    <td></td>
                                    <td class="indicator-row">• {{ $assessment->indicator->component }}{{ $damageLevel }}{{ $subIndicatorNames }}</td>
                                    <td></td>
                                    <td class="text-center">{{ $assessment->measurement_type === 'kerusakan' && $damageWeight >= 70 ? $componentCount : '' }}</td>
                                    <td class="text-center">{{ $assessment->measurement_type === 'kerusakan' && $damageWeight >= 30 && $damageWeight < 70 ? $componentCount : '' }}</td>
                                    <td class="text-center">{{ $assessment->measurement_type === 'kerusakan' && $damageWeight < 30 ? $componentCount : '' }}</td>
                                    <td class="text-center">-</td>
                                    <td class="text-right">-</td>
                                    <td class="text-right">{{ $assessment->measurement_type === 'kerusakan' && $damageWeight >= 70 ? number_format($value, 0, ',', '.') : '' }}</td>
                                    <td class="text-right">{{ $assessment->measurement_type === 'kerusakan' && $damageWeight >= 30 && $damageWeight < 70 ? number_format($value, 0, ',', '.') : '' }}</td>
                                    <td class="text-right">{{ $assessment->measurement_type === 'kerusakan' && $damageWeight < 30 ? number_format($value, 0, ',', '.') : '' }}</td>
                                    <td class="text-right">{{ $assessment->measurement_type === 'kerusakan' ? number_format($value, 0, ',', '.') : '' }}</td>
                                    <td class="text-right">{{ $assessment->measurement_type === 'kerugian' ? number_format($value, 0, ',', '.') : '' }}</td>
                                    <td class="text-right">{{ number_format($value, 0, ',', '.') }}</td>
                                    <td>{{ $assessment->notes ?? '' }}</td>
                                </tr>
                            @endif
                        @endforeach
                    @endif
                @endforeach

                {{-- Separator row --}}
                <tr class="separator-row">
                    <td colspan="15"></td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div style="margin-top: 20px; font-size: 8px; color: #666;">
        Dicetak pada: {{ now()->format('d F Y H:i') }} WIB
    </div>
</body>
</html>
