@extends('layouts.app')
@section('title','Reports')
@section('page-title','Analytics & Reports')
@section('breadcrumb','Analytics / Reports')
@section('content')
<div class="space-y-6">

    {{-- Date Range Filter --}}
    <div class="content-card p-5">
        <form method="GET" class="flex flex-wrap items-end gap-4">
            <div>
                <label class="block text-xs font-medium text-gray-500 uppercase mb-1.5">From</label>
                <input type="date" name="from" value="{{ $from }}" class="border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-500 uppercase mb-1.5">To</label>
                <input type="date" name="to" value="{{ $to }}" class="border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
            </div>
            <button type="submit" class="bg-indigo-600 text-white px-5 py-2.5 rounded-xl text-sm font-medium hover:bg-indigo-700">Apply</button>
        </form>
    </div>

    {{-- Export Buttons --}}
    <div class="flex flex-wrap gap-3">
        <a href="{{ route('reports.tickets.pdf', ['from' => $from, 'to' => $to]) }}"
           class="flex items-center gap-2 px-4 py-2.5 bg-red-600 text-white rounded-xl text-sm font-medium hover:bg-red-700 transition-colors">
            <i class="bi bi-file-earmark-pdf"></i> Tickets PDF
        </a>
        <a href="{{ route('reports.tickets.excel', ['from' => $from, 'to' => $to]) }}"
           class="flex items-center gap-2 px-4 py-2.5 bg-green-600 text-white rounded-xl text-sm font-medium hover:bg-green-700 transition-colors">
            <i class="bi bi-file-earmark-excel"></i> Tickets Excel
        </a>
        <a href="{{ route('reports.licences.pdf') }}"
           class="flex items-center gap-2 px-4 py-2.5 bg-red-500 text-white rounded-xl text-sm font-medium hover:bg-red-600 transition-colors">
            <i class="bi bi-file-earmark-pdf"></i> Licences PDF
        </a>
        <a href="{{ route('reports.licences.excel') }}"
           class="flex items-center gap-2 px-4 py-2.5 bg-green-500 text-white rounded-xl text-sm font-medium hover:bg-green-600 transition-colors">
            <i class="bi bi-file-earmark-excel"></i> Licences Excel
        </a>
    </div>

    {{-- Charts Row --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="content-card p-6">
            <h3 class="font-semibold text-gray-800 mb-4 flex items-center gap-2">
                <i class="bi bi-pie-chart-fill text-indigo-500"></i> Tickets by Status ({{ $from }} — {{ $to }})
            </h3>
            <canvas id="ticketStatusChart" height="250"></canvas>
        </div>
        <div class="content-card p-6">
            <h3 class="font-semibold text-gray-800 mb-4 flex items-center gap-2">
                <i class="bi bi-bar-chart-fill text-cyan-500"></i> Tickets by Priority
            </h3>
            <canvas id="ticketPriorityChart" height="250"></canvas>
        </div>
    </div>

    {{-- Tickets by Agent --}}
    <div class="content-card p-6">
        <h3 class="font-semibold text-gray-800 mb-4 flex items-center gap-2">
            <i class="bi bi-person-bar-chart text-purple-500"></i> Tickets by Agent ({{ $from }} — {{ $to }})
        </h3>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="border-b">
                    <tr>
                        <th class="text-left py-3 text-xs font-semibold text-gray-500 uppercase">Agent</th>
                        <th class="text-right py-3 text-xs font-semibold text-gray-500 uppercase">Tickets Created</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($ticketsByAgent as $agent)
                    <tr>
                        <td class="py-3 font-medium text-gray-800">{{ $agent->name }}</td>
                        <td class="py-3 text-right">
                            <span class="px-3 py-1 bg-indigo-100 text-indigo-700 rounded-full text-xs font-semibold">
                                {{ $agent->total_tickets }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="2" class="py-8 text-center text-gray-400">No data for this period.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Licences by Status --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="content-card p-6">
            <h3 class="font-semibold text-gray-800 mb-4 flex items-center gap-2">
                <i class="bi bi-key-fill text-amber-500"></i> Licence Status Overview
            </h3>
            <canvas id="licenceStatusChart" height="250"></canvas>
        </div>

        {{-- Expiring this month --}}
        <div class="content-card p-6">
            <h3 class="font-semibold text-gray-800 mb-4 flex items-center gap-2">
                <i class="bi bi-calendar-x-fill text-red-500"></i> Expiring This Month
            </h3>
            <div class="space-y-2 max-h-72 overflow-y-auto">
                @forelse($expiringThisMonth as $lic)
                <div class="flex items-center justify-between py-2 border-b last:border-0">
                    <div>
                        <div class="text-sm font-medium text-gray-800">{{ $lic->client->name }}</div>
                        <div class="text-xs text-gray-400">{{ $lic->product->name }}</div>
                    </div>
                    <div class="text-right">
                        <div class="text-xs text-red-600 font-semibold">{{ $lic->expiry_date->format('d M') }}</div>
                        <div class="text-xs text-gray-400">{{ $lic->getDaysUntilExpiry() }}d</div>
                    </div>
                </div>
                @empty
                <p class="text-gray-400 text-sm text-center py-8">No licences expiring this month.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Ticket Status Pie
new Chart(document.getElementById('ticketStatusChart'), {
    type: 'doughnut',
    data: {
        labels: {!! json_encode($ticketsByStatus->keys()->map(fn($k) => str_replace('_',' ',ucfirst($k)))->values()) !!},
        datasets: [{ data: {!! json_encode($ticketsByStatus->values()) !!}, backgroundColor: ['#3b82f6','#f59e0b','#10b981','#6b7280'], borderWidth: 0 }]
    },
    options: { cutout: '65%', plugins: { legend: { position: 'bottom' } } }
});

// Ticket Priority Bar
new Chart(document.getElementById('ticketPriorityChart'), {
    type: 'bar',
    data: {
        labels: {!! json_encode($ticketsByPriority->keys()->map(fn($k) => ucfirst($k))->values()) !!},
        datasets: [{ label: 'Tickets', data: {!! json_encode($ticketsByPriority->values()) !!}, backgroundColor: ['#10b981','#3b82f6','#f59e0b','#ef4444'], borderRadius: 6 }]
    },
    options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
});

// Licence Status Doughnut
new Chart(document.getElementById('licenceStatusChart'), {
    type: 'doughnut',
    data: {
        labels: {!! json_encode($licencesByStatus->keys()->map(fn($k) => str_replace('_',' ',ucfirst($k)))->values()) !!},
        datasets: [{ data: {!! json_encode($licencesByStatus->values()) !!}, backgroundColor: ['#10b981','#f59e0b','#ef4444','#9ca3af'], borderWidth: 0 }]
    },
    options: { cutout: '65%', plugins: { legend: { position: 'bottom' } } }
});
</script>
@endpush
