<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Tickets Report</title>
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
        .status-open { color: #dc2626; font-weight: bold; }
        .status-in_progress { color: #d97706; font-weight: bold; }
        .status-resolved { color: #16a34a; font-weight: bold; }
        .status-closed { color: #4b5563; font-weight: bold; }
        .priority-low { color: #10b981; }
        .priority-medium { color: #3b82f6; }
        .priority-high { color: #f59e0b; }
        .priority-critical { color: #ef4444; font-weight: bold; }
        .footer { position: fixed; bottom: 0; width: 100%; text-align: center; font-size: 10px; color: #999; border-top: 1px solid #eee; padding-top: 10px; }
    </style>
</head>
<body>

<div class="header">
    <h1>Support Tickets Report</h1>
    <p>Global Cyber Security Group</p>
</div>

<div class="meta">
    <p><strong>Period:</strong> {{ $from }} to {{ $to }}</p>
    <p><strong>Total Tickets:</strong> {{ $tickets->count() }}</p>
    <p><strong>Generated On:</strong> {{ now()->format('d M Y H:i:s') }}</p>
</div>

<table>
    <thead>
        <tr>
            <th>Ticket #</th>
            <th>Client</th>
            <th>Subject</th>
            <th>Priority</th>
            <th>Status</th>
            <th>Created</th>
            <th>Assigned To</th>
        </tr>
    </thead>
    <tbody>
        @foreach($tickets as $ticket)
        <tr>
            <td style="font-family: monospace;">{{ $ticket->ticket_number }}</td>
            <td>{{ $ticket->client->name }}</td>
            <td>{{ \Illuminate\Support\Str::limit($ticket->subject, 40) }}</td>
            <td class="priority-{{ $ticket->priority }}">{{ ucfirst($ticket->priority) }}</td>
            <td class="status-{{ $ticket->status }}">{{ str_replace('_', ' ', ucfirst($ticket->status)) }}</td>
            <td>{{ $ticket->created_at->format('Y-m-d H:i') }}</td>
            <td>{{ $ticket->assignee?->name ?? 'Unassigned' }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<div class="footer">
    Report generated automatically by GCSG Smart Management System
</div>

</body>
</html>
