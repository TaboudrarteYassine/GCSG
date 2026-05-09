@extends('layouts.app')
@section('title','Tickets')
@section('page-title','Support Tickets')
@section('breadcrumb','Support / Tickets')
@section('content')
<div class="space-y-4">
    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold text-gray-800">Ticket Management</h2>
            <p class="text-gray-400 text-sm mt-0.5">{{ $tickets->total() }} tickets total</p>
        </div>
        @can('create tickets')
        <a href="{{ route('tickets.create') }}" class="bg-indigo-600 text-white px-4 py-2.5 rounded-xl text-sm font-semibold hover:bg-indigo-700 flex items-center gap-2 shadow-sm">
            <i class="bi bi-plus-lg"></i> New Ticket
        </a>
        @endcan
    </div>

    {{-- Filters --}}
    <div class="content-card p-4">
        <form method="GET" class="flex flex-wrap gap-3">
            <div class="relative flex-1 min-w-48">
                <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                <input type="text" name="search" placeholder="Search tickets..." value="{{ $filters['search'] ?? '' }}"
                       class="w-full pl-9 pr-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
            </div>
            <select name="status" class="border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                <option value="">All Status</option>
                @foreach($statuses as $val => $label)
                <option value="{{ $val }}" {{ ($filters['status'] ?? '') === $val ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
            <select name="priority" class="border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                <option value="">All Priority</option>
                @foreach($priorities as $val => $label)
                <option value="{{ $val }}" {{ ($filters['priority'] ?? '') === $val ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
            @if(auth()->user()->hasRole('admin'))
            <select name="assigned_to" class="border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                <option value="">All Technicians</option>
                @foreach($techs as $tech)
                <option value="{{ $tech->id }}" {{ ($filters['assigned_to'] ?? '') == $tech->id ? 'selected' : '' }}>{{ $tech->name }}</option>
                @endforeach
            </select>
            @endif
            <button type="submit" class="bg-indigo-600 text-white px-4 py-2.5 rounded-xl text-sm font-medium hover:bg-indigo-700">Filter</button>
            <a href="{{ route('tickets.index') }}" class="px-4 py-2.5 border border-gray-200 rounded-xl text-sm text-gray-600 hover:bg-gray-50">Clear</a>
        </form>
    </div>

    {{-- Status tabs --}}
    <div class="flex gap-2 overflow-x-auto pb-1">
        @php $currentStatus = $filters['status'] ?? ''; @endphp
        <a href="{{ route('tickets.index') }}" class="flex-shrink-0 px-4 py-2 rounded-xl text-sm font-medium transition-colors {{ $currentStatus === '' ? 'bg-indigo-600 text-white' : 'bg-white text-gray-600 hover:bg-gray-50 border border-gray-200' }}">
            All Tickets
        </a>
        @foreach($statuses as $val => $label)
        <a href="{{ route('tickets.index', ['status' => $val]) }}" class="flex-shrink-0 px-4 py-2 rounded-xl text-sm font-medium transition-colors {{ $currentStatus === $val ? 'bg-indigo-600 text-white' : 'bg-white text-gray-600 hover:bg-gray-50 border border-gray-200' }}">
            {{ $label }}
        </a>
        @endforeach
    </div>

    {{-- Table --}}
    <div class="content-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="border-b bg-gray-50">
                    <tr>
                        <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase">Ticket #</th>
                        <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase">Subject</th>
                        <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase">Client</th>
                        <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase">Priority</th>
                        <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase">Status</th>
                        <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase">Assigned To</th>
                        <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase">Created</th>
                        <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($tickets as $ticket)
                    <tr class="hover:bg-gray-50 transition-colors {{ $ticket->isOverdue() ? 'bg-red-50/40' : '' }}">
                        <td class="px-6 py-4">
                            <span class="font-mono text-xs font-medium text-gray-500">{{ $ticket->ticket_number }}</span>
                            @if($ticket->isOverdue())
                                <span class="ml-1 px-1.5 py-0.5 bg-red-100 text-red-600 text-xs rounded font-medium">OVERDUE</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <a href="{{ route('tickets.show', $ticket) }}" class="font-medium text-gray-800 hover:text-indigo-600 transition-colors">
                                {{ Str::limit($ticket->subject, 45) }}
                            </a>
                            <div class="text-xs text-gray-400 mt-0.5">{{ ucfirst($ticket->category) }}</div>
                        </td>
                        <td class="px-6 py-4 text-gray-600">{{ $ticket->client->name }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold priority-{{ $ticket->priority }}">
                                {{ ucfirst($ticket->priority) }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold status-{{ $ticket->status }}">
                                {{ str_replace('_', ' ', ucfirst($ticket->status)) }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            @if($ticket->assignee)
                                <div class="flex items-center gap-2">
                                    <div class="w-6 h-6 rounded-full bg-indigo-100 flex items-center justify-center text-xs font-bold text-indigo-600">
                                        {{ strtoupper(substr($ticket->assignee->name, 0, 1)) }}
                                    </div>
                                    <span class="text-sm text-gray-700">{{ $ticket->assignee->name }}</span>
                                </div>
                            @else
                                <span class="text-gray-300 text-sm">Unassigned</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-xs text-gray-400">{{ $ticket->created_at->diffForHumans() }}</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-1">
                                <a href="{{ route('tickets.show', $ticket) }}" class="p-1.5 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" title="View">
                                    <i class="bi bi-eye"></i>
                                </a>
                                @can('edit tickets')
                                <a href="{{ route('tickets.edit', $ticket) }}" class="p-1.5 text-gray-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                @endcan
                                @can('delete tickets')
                                <div x-data="{ open: false }">
                                    <button @click="open = true" class="p-1.5 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors" title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                    <div x-show="open" x-cloak class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center" style="display:none;">
                                        <div @click.outside="open = false" class="bg-white rounded-2xl p-6 max-w-sm mx-4 shadow-2xl">
                                            <h3 class="font-bold text-gray-800 text-center mb-2">Delete Ticket?</h3>
                                            <p class="text-gray-500 text-sm text-center mb-5">Delete <strong>#{{ $ticket->ticket_number }}</strong>?</p>
                                            <div class="flex gap-3">
                                                <button @click="open = false" class="flex-1 py-2.5 border rounded-xl text-sm">Cancel</button>
                                                <form action="{{ route('tickets.destroy', $ticket) }}" method="POST" class="flex-1">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="w-full py-2.5 bg-red-600 text-white rounded-xl text-sm font-medium">Delete</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endcan
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-6 py-16 text-center">
                            <i class="bi bi-ticket text-gray-200 text-5xl block mb-3"></i>
                            <p class="text-gray-400 font-medium">No tickets found</p>
                            @can('create tickets')
                            <a href="{{ route('tickets.create') }}" class="mt-4 inline-flex items-center gap-2 bg-indigo-600 text-white px-4 py-2 rounded-xl text-sm">
                                <i class="bi bi-plus-lg"></i> Create First Ticket
                            </a>
                            @endcan
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($tickets->hasPages())
        <div class="px-6 py-4 border-t">{{ $tickets->appends(request()->query())->links() }}</div>
        @endif
    </div>
</div>
@endsection
