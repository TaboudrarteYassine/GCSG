<!DOCTYPE html>
<html><head><meta charset="UTF-8"><style>
body { font-family: Arial, sans-serif; background: #f4f7f9; margin: 0; padding: 20px; }
.container { max-width: 600px; margin: 0 auto; background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
.header { background: linear-gradient(135deg, #091836, #1e3a5f); padding: 32px; text-align: center; }
.header img { width: 48px; height: 48px; }
.header h1 { color: white; margin: 12px 0 4px; font-size: 20px; }
.header p { color: rgba(255,255,255,0.6); margin: 0; font-size: 14px; }
.body { padding: 32px; }
.alert-box { background: #fef3c7; border: 1px solid #fcd34d; border-radius: 8px; padding: 16px; margin-bottom: 24px; }
.alert-box p { margin: 0; color: #92400e; font-size: 14px; }
.detail-row { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #f3f4f6; font-size: 14px; }
.detail-row:last-child { border-bottom: none; }
.label { color: #6b7280; }
.value { font-weight: 600; color: #111827; }
.btn { display: inline-block; margin-top: 24px; background: #6366f1; color: white; padding: 12px 24px; border-radius: 8px; text-decoration: none; font-size: 14px; font-weight: 600; }
.footer { padding: 20px 32px; text-align: center; background: #f9fafb; border-top: 1px solid #e5e7eb; }
.footer p { margin: 0; font-size: 12px; color: #9ca3af; }
</style></head>
<body>
<div class="container">
    <div class="header">
        <h1>⚠️ Licence Expiry Alert</h1>
        <p>Global Cyber Security Group</p>
    </div>
    <div class="body">
        <p style="color:#374151;margin-bottom:20px;">Hello, a client licence is expiring soon and requires your attention.</p>
        <div class="alert-box">
            <p><strong>🗓 Expires on:</strong> {{ $licence->expiry_date->format('d F Y') }} ({{ $licence->getDaysUntilExpiry() }} days remaining)</p>
        </div>
        <div>
            <div class="detail-row"><span class="label">Client</span><span class="value">{{ $licence->client->name }}</span></div>
            <div class="detail-row"><span class="label">Company</span><span class="value">{{ $licence->client->company ?? 'N/A' }}</span></div>
            <div class="detail-row"><span class="label">Product</span><span class="value">{{ $licence->product->name }}</span></div>
            <div class="detail-row"><span class="label">Licence Key</span><span class="value" style="font-family:monospace;font-size:12px;">{{ $licence->licence_key }}</span></div>
            <div class="detail-row"><span class="label">Seats</span><span class="value">{{ $licence->seats }}</span></div>
        </div>
        <p style="margin-top:20px;color:#374151;font-size:14px;">Please contact the client to renew their licence before it expires.</p>
        <a href="{{ route('licences.show', $licence) }}" class="btn">View Licence →</a>
    </div>
    <div class="footer">
        <p>© {{ date('Y') }} Global Cyber Security Group. This is an automated alert.</p>
    </div>
</div>
</body></html>
