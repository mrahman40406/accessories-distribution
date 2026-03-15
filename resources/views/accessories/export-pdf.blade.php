<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Accessories Export</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 10px; }
        h1 { text-align: center; color: #0f172a; margin-bottom: 10px; }
        .print-date { text-align: right; font-size: 12px; color: #666; margin-bottom: 15px; }
        table { width: 100%; border-collapse: collapse; }
        table th { background: #2563eb; color: white; padding: 8px; text-align: left; font-weight: bold; }
        table td { padding: 8px; border-bottom: 1px solid #ddd; }
        table tr:nth-child(even) { background: #f3f4f6; }
        .value { text-align: right; }
        .status-new { color: #059669; font-weight: bold; }
        .status-repair { color: #b91c1c; font-weight: bold; }
    </style>
</head>
<body>
    <h1>Accessories Distribution Report</h1>
    <div class="print-date">Printed on: {{ now()->format('d-M-Y H:i') }}</div>

    <table>
        <thead>
            <tr>
                <th>Voucher No</th>
                <th>Date</th>
                <th>Accessory</th>
                <th>Division</th>
                <th>Appointment</th>
                <th>Name</th>
                <th>Qty</th>
                <th>Damage</th>
                <th class="value">Value (৳)</th>
                <th>Status</th>
                <th>Remarks</th>
            </tr>
        </thead>
        <tbody>
            @foreach($accessories as $item)
                <tr>
                    <td>{{ $item->voucher_no }}</td>
                    <td>{{ $item->issue_date->format('d-M-Y') }}</td>
                    <td>{{ $item->accessory->name ?? 'N/A' }}</td>
                    <td>{{ $item->division->name ?? 'N/A' }}</td>
                    <td>{{ $item->appointment->name ?? 'N/A' }}</td>
                    <td>{{ $item->name }}</td>
                    <td style="text-align: center;">{{ $item->quantity }}</td>
                    <td style="text-align: center;">{{ $item->damage_quantity }}</td>
                    <td class="value">{{ number_format($item->value, 2) }}</td>
                    <td>
                        <span class="status-{{ $item->status }}">{{ ucfirst($item->status) }}</span>
                    </td>
                    <td>{{ $item->remarks ?? '' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div style="margin-top: 20px; padding-top: 20px; border-top: 1px solid #ddd; text-align: center; font-size: 12px; color: #666;">
        Total Records: {{ count($accessories) }}
    </div>
</body>
</html>
