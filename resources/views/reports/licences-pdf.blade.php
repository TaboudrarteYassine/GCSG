<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Licences Report</title>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size: 12px; color: #333; margin: 0; padding: 20px; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #1e3a8a; padding-bottom: 10px; }
        .header h1 { color: #1e3a8a; margin: 0 0 5px 0; font-size: 24px; }
        .header p { margin: 0; color: #666; font-size: 14px; }
        .meta { margin-bottom: 20px; font-size: 12px; color: #555; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f3f4f6; color: #374151; font-weight: bold; text-transform: uppercase; font-size: 10px; }
        tr:nth-child(even) { background-color: #f9fafb; }
        .status-active { color: #16a34a; font-weight: bold; }
        .status-expiring_soon { color: #d97706; font-weight: bold; }
        .status-expired { color: #dc2626; font-weight: bold; }
        .footer { position: fixed; bottom: 0; width: 100%; text-align: center; font-size: 10px; color: #999; border-top: 1px solid #eee; padding-top: 10px; }
    </style>
</head>
<body>

<div class="header">
    <h1>All Licences Report</h1>
    <p>Global Cyber Security Group</p>
</div>

<div class="meta">
    <p><strong>Total Licences:</strong> {{ $licences->count() }}</p>
    <p><strong>Generated On:</strong> {{ now()->format('d M Y H:i:s') }}</p>
</div>

<table>
    <thead>
        <tr>
            <th>Licence Key</th>
            <th>Client</th>
            <th>Product</th>
            <th>Seats</th>
            <th>Expiry Date</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach($licences as $licence)
        <tr>
            <td style="font-family: monospace;">{{ $licence->licence_key }}</td>
            <td>{{ $licence->client->name }}</td>
            <td>{{ $licence->product->name }}</td>
            <td style="text-align: center;">{{ $licence->seats }}</td>
            <td>{{ $licence->expiry_date->format('Y-m-d') }}</td>
            <td class="status-{{ $licence->status }}">{{ str_replace('_', ' ', ucfirst($licence->status)) }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<div class="footer">
    Report generated automatically by GCSG Smart Management System
</div>

</body>
</html>
