@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('breadcrumb', 'Home / Dashboard')

@section('content')
<div class="space-y-6">

@auth
@php $user = auth()->user(); @endphp

{{-- ═══════════════════════════════════════════════════════════════ --}}
{{-- ADMIN DASHBOARD --}}
{{-- ═══════════════════════════════════════════════════════════════ --}}
@if($user->hasRole('admin'))

{{-- Greeting --}}
<div class="flex items-center justify-between">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Good {{ now()->hour < 12 ? 'morning' : (now()->hour < 18 ? 'afternoon' : 'evening') }}, {{ explode(' ', $user->name)[0] }} 👋</h2>
        <p class="text-gray-400 text-sm mt-1">Here's what's happening at GCSG today.</p>
    </div>
    <div class="text-right text-sm text-gray-400">
        <div class="font-medium text-gray-600">{{ now()->format('l') }}</div>
        <div>{{ now()->format('d M Y') }}</div>
    </div>
</div>

{{-- Stat Cards --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="stat-card">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-400 text-xs font-medium uppercase tracking-wider">Total Clients</p>
                <p class="text-3xl font-bold text-gray-800 mt-1">{{ $data['total_clients'] }}</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center">
                <i class="bi bi-people-fill text-blue-500 text-xl"></i>
            </div>
        </div>
        <a href="{{ route('clients.index') }}" class="text-xs text-indigo-500 mt-3 inline-flex items-center gap-1 hover:gap-2 transition-all">
            View all <i class="bi bi-arrow-right"></i>
        </a>
    </div>

    <div class="stat-card">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-400 text-xs font-medium uppercase tracking-wider">Open Tickets</p>
                <p class="text-3xl font-bold text-gray-800 mt-1">{{ $data['open_tickets'] }}</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-red-50 flex items-center justify-center">
                <i class="bi bi-ticket-fill text-red-500 text-xl"></i>
            </div>
        </div>
        <a href="{{ route('tickets.index', ['status' => 'open']) }}" class="text-xs text-indigo-500 mt-3 inline-flex items-center gap-1 hover:gap-2 transition-all">
            View open <i class="bi bi-arrow-right"></i>
        </a>
    </div>

    <div class="stat-card">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-400 text-xs font-medium uppercase tracking-wider">Expiring Soon</p>
                <p class="text-3xl font-bold text-amber-500 mt-1">{{ $data['expiring_licences'] }}</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-amber-50 flex items-center justify-center">
                <i class="bi bi-key-fill text-amber-500 text-xl"></i>
            </div>
        </div>
        <a href="{{ route('licences.index', ['status' => 'expiring_soon']) }}" class="text-xs text-amber-500 mt-3 inline-flex items-center gap-1 hover:gap-2 transition-all">
            View licences <i class="bi bi-arrow-right"></i>
        </a>
    </div>

    <div class="stat-card">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-400 text-xs font-medium uppercase tracking-wider">Team Members</p>
                <p class="text-3xl font-bold text-gray-800 mt-1">{{ $data['total_users'] }}</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-purple-50 flex items-center justify-center">
                <i class="bi bi-person-badge-fill text-purple-500 text-xl"></i>
            </div>
        </div>
        <a href="{{ route('users.index') }}" class="text-xs text-indigo-500 mt-3 inline-flex items-center gap-1 hover:gap-2 transition-all">
            Manage team <i class="bi bi-arrow-right"></i>
        </a>
    </div>
</div>

{{-- Charts Row --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Tickets by Status -- Doughnut --}}
    <div class="content-card p-6">
        <h3 class="font-semibold text-gray-800 mb-4 flex items-center gap-2">
            <i class="bi bi-pie-chart-fill text-indigo-500"></i> Tickets by Status
        </h3>
        <canvas id="ticketStatusChart" height="220"></canvas>
    </div>

    {{-- Tickets Last 7 Days -- Line --}}
    <div class="content-card p-6 lg:col-span-2">
        <h3 class="font-semibold text-gray-800 mb-4 flex items-center gap-2">
            <i class="bi bi-graph-up text-cyan-500"></i> Tickets — Last 7 Days
        </h3>
        <canvas id="ticketsTrendChart" height="100"></canvas>
    </div>
</div>

{{-- Licence Summary + Team Performance --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

    {{-- Licence Status --}}
    <div class="content-card p-6">
        <h3 class="font-semibold text-gray-800 mb-4 flex items-center gap-2">
            <i class="bi bi-key-fill text-amber-500"></i> Licence Status Overview
        </h3>
        <div class="space-y-3">
            @php
                $licenceData = [
                    'active'        => [$data['active_licences'],   'bg-green-500', 'Active'],
                    'expiring_soon' => [$data['expiring_licences'],  'bg-amber-500', 'Expiring Soon'],
                    'expired'       => [$data['expired_licences'],   'bg-red-500',   'Expired'],
                ];
                $licenceTotal = max(1, $data['total_licences']);
            @endphp
            @foreach($licenceData as $status => [$count, $color, $label])
            <div>
                <div class="flex justify-between text-sm mb-1">
                    <span class="text-gray-600">{{ $label }}</span>
                    <span class="font-semibold text-gray-800">{{ $count }}</span>
                </div>
                <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                    <div class="{{ $color }} h-full rounded-full transition-all duration-700"
                         style="width: {{ round($count / $licenceTotal * 100) }}%"></div>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Expiring soon list --}}
        @if($data['expiring_soon']->count())
        <div class="mt-5 border-t pt-4">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-3">Expiring Soon</p>
            @foreach($data['expiring_soon'] as $lic)
            <div class="flex items-center justify-between py-2 border-b last:border-0">
                <div>
                    <div class="text-sm font-medium text-gray-800">{{ $lic->client->name }}</div>
                    <div class="text-xs text-gray-400">{{ $lic->product->name }}</div>
                </div>
                <div class="text-right">
                    <div class="text-xs text-amber-600 font-semibold">{{ $lic->expiry_date->format('d M Y') }}</div>
                    <div class="text-xs text-gray-400">{{ $lic->getDaysUntilExpiry() }}d left</div>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>

    {{-- Team Performance --}}
    <div class="content-card p-6">
        <h3 class="font-semibold text-gray-800 mb-4 flex items-center gap-2">
            <i class="bi bi-trophy-fill text-yellow-500"></i> Team Performance
        </h3>
        @forelse($data['team_performance'] as $member)
        <div class="flex items-center gap-3 py-3 border-b last:border-0">
            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-indigo-400 to-cyan-400 flex items-center justify-center text-white font-bold text-sm flex-shrink-0">
                {{ strtoupper(substr($member->name, 0, 1)) }}
            </div>
            <div class="flex-1 min-w-0">
                <div class="text-sm font-semibold text-gray-800">{{ $member->name }}</div>
                <div class="flex items-center gap-3 mt-1">
                    <span class="text-xs text-gray-400">{{ $member->total ?? 0 }} assigned</span>
                    <span class="text-xs text-green-600 font-medium">{{ $member->resolved ?? 0 }} resolved</span>
                </div>
                <div class="mt-1.5 h-1.5 bg-gray-100 rounded-full overflow-hidden">
                    @php $perc = $member->total > 0 ? round($member->resolved / $member->total * 100) : 0; @endphp
                    <div class="h-full bg-gradient-to-r from-indigo-500 to-cyan-400 rounded-full" style="width: {{ $perc }}%"></div>
                </div>
            </div>
            <div class="text-right">
                <div class="text-lg font-bold text-gray-800">{{ $perc }}%</div>
                <div class="text-xs text-gray-400">resolved</div>
            </div>
        </div>
        @empty
        <p class="text-gray-400 text-sm text-center py-8">No techniciens found.</p>
        @endforelse
    </div>
</div>

{{-- Recent Tickets --}}
<div class="content-card">
    <div class="flex items-center justify-between px-6 py-4 border-b">
        <h3 class="font-semibold text-gray-800 flex items-center gap-2">
            <i class="bi bi-clock-history text-indigo-500"></i> Recent Tickets
        </h3>
        <a href="{{ route('tickets.index') }}" class="text-xs text-indigo-600 hover:text-indigo-800 font-medium">View all →</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b bg-gray-50">
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Ticket</th>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Client</th>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Priority</th>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Assigned</th>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Created</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($data['recent_tickets'] as $ticket)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4">
                        <a href="{{ route('tickets.show', $ticket) }}" class="font-medium text-indigo-600 hover:text-indigo-800">
                            #{{ $ticket->ticket_number }}
                        </a>
                        <div class="text-xs text-gray-400 truncate max-w-48">{{ $ticket->subject }}</div>
                    </td>
                    <td class="px-6 py-4 text-gray-600">{{ $ticket->client->name }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 rounded-full text-xs font-medium priority-{{ $ticket->priority }}">
                            {{ ucfirst($ticket->priority) }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 rounded-full text-xs font-medium status-{{ $ticket->status }}">
                            {{ str_replace('_', ' ', ucfirst($ticket->status)) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-gray-600 text-sm">{{ $ticket->assignee?->name ?? '—' }}</td>
                    <td class="px-6 py-4 text-gray-400 text-xs">{{ $ticket->created_at->diffForHumans() }}</td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-6 py-8 text-center text-gray-400">No tickets found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@elseif($user->hasRole('support_agent'))

{{-- ═══════════════════════════════════════════════════════════════ --}}
{{-- SUPPORT AGENT DASHBOARD --}}
{{-- ═══════════════════════════════════════════════════════════════ --}}
<div class="flex items-center justify-between">
    <h2 class="text-2xl font-bold text-gray-800">My Tickets Overview</h2>
    <a href="{{ route('tickets.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-xl text-sm font-medium hover:bg-indigo-700 flex items-center gap-2 transition-colors">
        <i class="bi bi-plus-lg"></i> New Ticket
    </a>
</div>

<div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
    @foreach([
        ['My Tickets', $data['my_tickets'], 'bi-ticket-fill', 'blue'],
        ['Open', $data['my_open'], 'bi-circle', 'red'],
        ['In Progress', $data['my_in_progress'], 'bi-arrow-repeat', 'yellow'],
        ['Resolved', $data['my_resolved'], 'bi-check-circle-fill', 'green'],
    ] as [$label, $count, $icon, $color])
    <div class="stat-card">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-400 text-xs font-medium uppercase tracking-wider">{{ $label }}</p>
                <p class="text-3xl font-bold text-gray-800 mt-1">{{ $count }}</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-{{ $color }}-50 flex items-center justify-center">
                <i class="bi {{ $icon }} text-{{ $color }}-500 text-xl"></i>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="content-card">
    <div class="flex items-center justify-between px-6 py-4 border-b">
        <h3 class="font-semibold text-gray-800">My Recent Tickets</h3>
        <a href="{{ route('tickets.index') }}" class="text-xs text-indigo-600 font-medium">View all →</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Ticket</th>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Client</th>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Priority</th>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Status</th>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Created</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($data['recent_tickets'] as $ticket)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">
                        <a href="{{ route('tickets.show', $ticket) }}" class="font-medium text-indigo-600">#{{ $ticket->ticket_number }}</a>
                        <div class="text-xs text-gray-400">{{ Str::limit($ticket->subject, 40) }}</div>
                    </td>
                    <td class="px-6 py-4 text-gray-600">{{ $ticket->client->name }}</td>
                    <td class="px-6 py-4"><span class="px-2 py-1 rounded-full text-xs priority-{{ $ticket->priority }}">{{ ucfirst($ticket->priority) }}</span></td>
                    <td class="px-6 py-4"><span class="px-2 py-1 rounded-full text-xs status-{{ $ticket->status }}">{{ str_replace('_',' ',ucfirst($ticket->status)) }}</span></td>
                    <td class="px-6 py-4 text-gray-400 text-xs">{{ $ticket->created_at->diffForHumans() }}</td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-6 py-8 text-center text-gray-400">No tickets yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@elseif($user->hasRole('technicien'))

{{-- ═══════════════════════════════════════════════════════════════ --}}
{{-- TECHNICIEN DASHBOARD --}}
{{-- ═══════════════════════════════════════════════════════════════ --}}
<h2 class="text-2xl font-bold text-gray-800">My Work Queue</h2>

<div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
    @foreach([
        ['Assigned', $data['assigned_tickets'], 'bi-inbox-fill', 'blue'],
        ['Resolved Today', $data['resolved_today'], 'bi-check-circle-fill', 'green'],
        ['Total Resolved', $data['total_resolved'], 'bi-award-fill', 'indigo'],
        ['Overdue', $data['overdue'], 'bi-exclamation-triangle-fill', 'red'],
    ] as [$label, $count, $icon, $color])
    <div class="stat-card">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-400 text-xs font-medium uppercase tracking-wider">{{ $label }}</p>
                <p class="text-3xl font-bold text-gray-800 mt-1">{{ $count }}</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-{{ $color }}-50 flex items-center justify-center">
                <i class="bi {{ $icon }} text-{{ $color }}-500 text-xl"></i>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="content-card">
    <div class="px-6 py-4 border-b flex items-center justify-between">
        <h3 class="font-semibold text-gray-800">My Assigned Tickets</h3>
        <a href="{{ route('tickets.index') }}" class="text-xs text-indigo-600 font-medium">View all →</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Ticket</th>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Client</th>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Priority</th>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Status</th>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Age</th>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($data['recent_tickets'] as $ticket)
                <tr class="hover:bg-gray-50 {{ $ticket->isOverdue() ? 'bg-red-50/50' : '' }}">
                    <td class="px-6 py-4">
                        <a href="{{ route('tickets.show', $ticket) }}" class="font-medium text-indigo-600">#{{ $ticket->ticket_number }}</a>
                        <div class="text-xs text-gray-400">{{ Str::limit($ticket->subject, 40) }}</div>
                    </td>
                    <td class="px-6 py-4 text-gray-600">{{ $ticket->client->name }}</td>
                    <td class="px-6 py-4"><span class="px-2 py-1 rounded-full text-xs priority-{{ $ticket->priority }}">{{ ucfirst($ticket->priority) }}</span></td>
                    <td class="px-6 py-4"><span class="px-2 py-1 rounded-full text-xs status-{{ $ticket->status }}">{{ str_replace('_',' ',ucfirst($ticket->status)) }}</span></td>
                    <td class="px-6 py-4 text-xs {{ $ticket->isOverdue() ? 'text-red-500 font-semibold' : 'text-gray-400' }}">
                        {{ $ticket->created_at->diffForHumans() }}
                        @if($ticket->isOverdue()) <i class="bi bi-exclamation-triangle-fill ml-1"></i> @endif
                    </td>
                    <td class="px-6 py-4">
                        <a href="{{ route('tickets.show', $ticket) }}" class="text-xs bg-indigo-50 text-indigo-600 px-3 py-1.5 rounded-lg font-medium hover:bg-indigo-100 transition-colors">
                            Work on it
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-6 py-8 text-center text-gray-400">No tickets assigned.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endif
@endauth
</div>
@endsection

@push('scripts')
<script>
@if(isset($data['tickets_by_status']))
// Ticket Status Doughnut
const statusCtx = document.getElementById('ticketStatusChart');
if (statusCtx) {
    new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode(collect($data['tickets_by_status'])->keys()->map(fn($k) => str_replace('_', ' ', ucfirst($k)))->values()) !!},
            datasets: [{
                data: {!! json_encode(collect($data['tickets_by_status'])->values()) !!},
                backgroundColor: ['#3b82f6', '#f59e0b', '#10b981', '#6b7280'],
                borderWidth: 0,
                hoverOffset: 6,
            }]
        },
        options: {
            cutout: '70%',
            plugins: { legend: { position: 'bottom', labels: { font: { size: 11 }, padding: 16 } } },
        }
    });
}
@endif

@if(isset($data['tickets_last_7_days']))
// Trend Line Chart
const trendCtx = document.getElementById('ticketsTrendChart');
if (trendCtx) {
    const trendData = {!! json_encode($data['tickets_last_7_days']) !!};
    new Chart(trendCtx, {
        type: 'line',
        data: {
            labels: trendData.map(d => d.date),
            datasets: [{
                label: 'Tickets',
                data: trendData.map(d => d.count),
                borderColor: '#6366f1',
                backgroundColor: 'rgba(99,102,241,0.1)',
                fill: true,
                tension: 0.4,
                pointRadius: 4,
                pointBackgroundColor: '#6366f1',
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { color: '#f1f5f9' } },
                x: { grid: { display: false } }
            }
        }
    });
}
@endif
</script>
@endpush
