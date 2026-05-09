<!DOCTYPE html>
<html><head><meta charset="UTF-8"><style>
body { font-family: Arial, sans-serif; background: #f4f7f9; margin: 0; padding: 20px; }
.container { max-width: 600px; margin: 0 auto; background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
.header { background: linear-gradient(135deg, #7f1d1d, #991b1b); padding: 32px; text-align: center; }
.header h1 { color: white; margin: 0 0 4px; font-size: 20px; }
.header p { color: rgba(255,255,255,0.7); margin: 0; font-size: 14px; }
.body { padding: 32px; }
.alert-box { background: #fee2e2; border: 1px solid #fca5a5; border-radius: 8px; padding: 16px; margin-bottom: 24px; }
.alert-box p { margin: 0; color: #991b1b; font-size: 14px; }
.detail-row { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #f3f4f6; font-size: 14px; }
.detail-row:last-child { border-bottom: none; }
.label { color: #6b7280; }
.value { font-weight: 600; color: #111827; }
.btn { display: inline-block; margin-top: 24px; background: #dc2626; color: white; padding: 12px 24px; border-radius: 8px; text-decoration: none; font-size: 14px; font-weight: 600; }
.footer { padding: 20px 32px; text-align: center; background: #f9fafb; border-top: 1px solid #e5e7eb; }
.footer p { margin: 0; font-size: 12px; color: #9ca3af; }
</style></head>
<body>
<div class="container">
    <div class="header">
        <h1>🚨 Overdue Ticket Alert</h1>
        <p>Global Cyber Security Group — Support System</p>
    </div>
    <div class="body">
        <p style="color:#374151;margin-bottom:20px;">A support ticket has been open for more than <strong>48 hours</strong> without resolution.</p>
        <div class="alert-box">
            <p><strong>⏱ Open since:</strong> {{ $ticket->created_at->format('d F Y H:i') }} ({{ $ticket->created_at->diffForHumans() }})</p>
        </div>
        <div>
            <div class="detail-row"><span class="label">Ticket #</span><span class="value" style="font-family:monospace;">{{ $ticket->ticket_number }}</span></div>
            <div class="detail-row"><span class="label">Subject</span><span class="value">{{ $ticket->subject }}</span></div>
            <div class="detail-row"><span class="label">Client</span><span class="value">{{ $ticket->client->name }}</span></div>
            <div class="detail-row"><span class="label">Priority</span><span class="value" style="text-transform:capitalize;">{{ $ticket->priority }}</span></div>
            <div class="detail-row"><span class="label">Status</span><span class="value" style="text-transform:capitalize;">{{ str_replace('_',' ',$ticket->status) }}</span></div>
            <div class="detail-row"><span class="label">Assigned To</span><span class="value">{{ $ticket->assignee?->name ?? 'Unassigned' }}</span></div>
            <div class="detail-row"><span class="label">Created By</span><span class="value">{{ $ticket->creator?->name }}</span></div>
        </div>
        <a href="{{ route('tickets.show', $ticket) }}" class="btn">View Ticket →</a>
    </div>
    <div class="footer">
        <p>© {{ date('Y') }} Global Cyber Security Group. This is an automated alert.</p>
    </div>
</div>
</body></html>
