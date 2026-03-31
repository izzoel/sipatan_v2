<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Logistics Items Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            line-height: 1.4;
        }
        h1 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 10px;
            font-size: 20px;
        }
        .header-info {
            text-align: center;
            margin-bottom: 20px;
            color: #666;
            font-size: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            padding: 8px;
            text-align: left;
            border: 1px solid #ddd;
            font-size: 10px;
        }
        th {
            background-color: #3498db;
            color: white;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .status-normal {
            color: #27ae60;
            font-weight: bold;
        }
        .status-low {
            color: #e67e22;
            font-weight: bold;
        }
        .status-expired {
            color: #e74c3c;
            font-weight: bold;
        }
        .status-expiring {
            color: #f39c12;
            font-weight: bold;
        }
        .summary {
            margin-top: 20px;
            padding: 10px;
            background-color: #ecf0f1;
            border-radius: 5px;
        }
        .summary-item {
            margin: 5px 0;
            font-size: 11px;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #999;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
    </style>
</head>
<body>
    <h1>LOGISTICS ITEMS INVENTORY REPORT</h1>
    <div class="header-info">
        Generated at: {{ $generatedAt }}<br>
        Total Items: {{ $items->count() }}
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 8%;">Code</th>
                <th style="width: 25%;">Item Name</th>
                <th style="width: 8%;">Unit</th>
                <th style="width: 10%;">Current Stock</th>
                <th style="width: 10%;">Min Stock</th>
                <th style="width: 12%;">Expired Date</th>
                <th style="width: 12%;">Status</th>
                <th style="width: 15%;">Description</th>
            </tr>
        </thead>
        <tbody>
            @php
                $totalStock = 0;
                $lowStockCount = 0;
                $expiredCount = 0;
                $expiringSoonCount = 0;
            @endphp

            @foreach($items as $item)
                @php
                    $totalStock += $item->current_stock;
                    $status = 'Normal';
                    $statusClass = 'status-normal';

                    if ($item->isExpired()) {
                        $status = 'Expired';
                        $statusClass = 'status-expired';
                        $expiredCount++;
                    } elseif ($item->isLowStock()) {
                        $status = 'Low Stock';
                        $statusClass = 'status-low';
                        $lowStockCount++;
                    } elseif ($item->isExpiringSoon()) {
                        $status = 'Expiring Soon';
                        $statusClass = 'status-expiring';
                        $expiringSoonCount++;
                    }
                @endphp
                <tr>
                    <td>{{ $item->code }}</td>
                    <td><strong>{{ $item->name }}</strong></td>
                    <td>{{ $item->unit }}</td>
                    <td style="text-align: center; font-weight: bold;">{{ $item->current_stock }}</td>
                    <td style="text-align: center;">{{ $item->min_stock }}</td>
                    <td>{{ $item->expired_date ? $item->expired_date->format('d M Y') : '-' }}</td>
                    <td class="{{ $statusClass }}">{{ $status }}</td>
                    <td>{{ $item->description ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="summary">
        <strong>Summary Statistics:</strong>
        <div class="summary-item">
            <strong>Total Items:</strong> {{ $items->count() }} items
        </div>
        <div class="summary-item">
            <strong>Total Stock:</strong> {{ $totalStock }} units
        </div>
        <div class="summary-item" style="color: #27ae60;">
            <strong>Normal Items:</strong> {{ $items->count() - $lowStockCount - $expiredCount - $expiringSoonCount }}
        </div>
        <div class="summary-item" style="color: #e67e22;">
            <strong>Low Stock Items:</strong> {{ $lowStockCount }}
        </div>
        <div class="summary-item" style="color: #f39c12;">
            <strong>Expiring Soon:</strong> {{ $expiringSoonCount }}
        </div>
        <div class="summary-item" style="color: #e74c3c;">
            <strong>Expired Items:</strong> {{ $expiredCount }}
        </div>
    </div>

    <div class="footer">
        BPBD Disaster Report System - Logistics Management
    </div>
</body>
</html>
