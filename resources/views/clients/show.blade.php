@extends('layouts.app')
@section('title', $client->name)
@section('page-title', $client->name)
@section('breadcrumb', 'CRM / Clients / ' . $client->name)
@section('content')
<div class="space-y-6">
    {{-- Header --}}
    <div class="flex items-center justify-between">
        <a href="{{ route('clients.index') }}" class="flex items-center gap-2 text-gray-500 hover:text-gray-700 text-sm font-medium transition-colors">
            <i class="bi bi-arrow-left"></i> Back to Clients
        </a>
        @can('edit clients')
        <a href="{{ route('clients.edit', $client) }}" class="bg-indigo-600 text-white px-4 py-2 rounded-xl text-sm font-medium hover:bg-indigo-700 flex items-center gap-2">
            <i class="bi bi-pencil"></i> Edit Client
        </a>
        @endcan
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Client Info Card --}}
        <div class="lg:col-span-1">
            <div class="content-card p-6 text-center">
                <div class="w-20 h-20 rounded-full bg-gradient-to-br from-indigo-500 to-cyan-400 flex items-center justify-center text-white font-bold text-3xl mx-auto mb-4">
                    {{ strtoupper(substr($client->name, 0, 1)) }}
                </div>
                <h2 class="text-xl font-bold text-gray-800">{{ $client->name }}</h2>
                <p class="text-gray-400 text-sm">{{ $client->company ?? 'No company' }}</p>
                <div class="mt-5 space-y-3 text-left">
                    <div class="flex items-center gap-3 text-sm">
                        <i class="bi bi-envelope text-indigo-500 w-5"></i>
                        <a href="mailto:{{ $client->email }}" class="text-gray-600 hover:text-indigo-600">{{ $client->email }}</a>
                    </div>
                    @if($client->phone)
                    <div class="flex items-center gap-3 text-sm">
                        <i class="bi bi-telephone text-green-500 w-5"></i>
                        <span class="text-gray-600">{{ $client->phone }}</span>
                    </div>
                    @endif
                    @if($client->address)
                    <div class="flex items-start gap-3 text-sm">
                        <i class="bi bi-geo-alt text-red-500 w-5 mt-0.5"></i>
                        <span class="text-gray-600">{{ $client->address }}</span>
                    </div>
                    @endif
                    @if($client->notes)
                    <div class="mt-4 p-3 bg-gray-50 rounded-xl">
                        <p class="text-xs font-semibold text-gray-400 uppercase mb-1">Notes</p>
                        <p class="text-sm text-gray-600">{{ $client->notes }}</p>
                    </div>
                    @endif
                </div>
                <div class="mt-5 pt-5 border-t grid grid-cols-2 gap-3">
                    <div class="text-center">
                        <div class="text-2xl font-bold text-blue-600">{{ $client->licences->count() }}</div>
                        <div class="text-xs text-gray-400">Licences</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-bold text-purple-600">{{ $client->tickets->count() }}</div>
                        <div class="text-xs text-gray-400">Tickets</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Licences & Tickets --}}
        <div class="lg:col-span-2 space-y-5">
            {{-- Licences --}}
            <div class="content-card">
                <div class="flex items-center justify-between px-6 py-4 border-b">
                    <h3 class="font-semibold text-gray-800 flex items-center gap-2"><i class="bi bi-key-fill text-amber-500"></i> Licences</h3>
                    @can('create licences')
                    <a href="{{ route('licences.create', ['client_id' => $client->id]) }}" class="text-xs bg-amber-50 text-amber-700 px-3 py-1.5 rounded-lg hover:bg-amber-100 font-medium">
                        + Add Licence
                    </a>
                    @endcan
                </div>
                <div class="divide-y">
                    @forelse($client->licences as $lic)
                    <div class="flex items-center justify-between px-6 py-3">
                        <div>
                            <div class="text-sm font-medium text-gray-800">{{ $lic->product->name ?? 'Unknown' }}</div>
                            <div class="text-xs text-gray-400 font-mono">{{ $lic->licence_key }}</div>
                        </div>
                        <div class="text-right">
                            <span class="px-2 py-1 rounded-full text-xs font-medium
                                {{ $lic->status === 'active' ? 'bg-green-100 text-green-700' : ($lic->status === 'expired' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') }}">
                                {{ ucfirst(str_replace('_', ' ', $lic->status)) }}
                            </span>
                            <div class="text-xs text-gray-400 mt-0.5">Exp: {{ $lic->expiry_date->format('d M Y') }}</div>
                        </div>
                    </div>
                    @empty
                    <div class="px-6 py-8 text-center text-gray-400 text-sm">No licences assigned to this client.</div>
                    @endforelse
                </div>
            </div>

            {{-- Tickets --}}
            <div class="content-card">
                <div class="flex items-center justify-between px-6 py-4 border-b">
                    <h3 class="font-semibold text-gray-800 flex items-center gap-2"><i class="bi bi-ticket-fill text-indigo-500"></i> Support Tickets</h3>
                    @can('create tickets')
                    <a href="{{ route('tickets.create', ['client_id' => $client->id]) }}" class="text-xs bg-indigo-50 text-indigo-700 px-3 py-1.5 rounded-lg hover:bg-indigo-100 font-medium">
                        + Open Ticket
                    </a>
                    @endcan
                </div>
                <div class="divide-y">
                    @forelse($client->tickets as $ticket)
                    <div class="flex items-center justify-between px-6 py-3">
                        <div>
                            <a href="{{ route('tickets.show', $ticket) }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-800">
                                #{{ $ticket->ticket_number }}
                            </a>
                            <div class="text-xs text-gray-500">{{ Str::limit($ticket->subject, 50) }}</div>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="px-2 py-1 rounded-full text-xs font-medium priority-{{ $ticket->priority }}">{{ ucfirst($ticket->priority) }}</span>
                            <span class="px-2 py-1 rounded-full text-xs font-medium status-{{ $ticket->status }}">{{ str_replace('_', ' ', ucfirst($ticket->status)) }}</span>
                        </div>
                    </div>
                    @empty
                    <div class="px-6 py-8 text-center text-gray-400 text-sm">No tickets for this client.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
