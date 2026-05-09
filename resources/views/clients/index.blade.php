@extends('layouts.app')
@section('title', 'Clients')
@section('page-title', 'Clients')
@section('breadcrumb', 'CRM / Clients')

@section('content')
<div class="space-y-4">

{{-- Header --}}
<div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
    <div>
        <h2 class="text-xl font-bold text-gray-800">Client Management</h2>
        <p class="text-gray-400 text-sm mt-0.5">{{ $clients->total() }} clients total</p>
    </div>
    @can('create clients')
    <a href="{{ route('clients.create') }}"
       class="bg-indigo-600 text-white px-4 py-2.5 rounded-xl text-sm font-semibold hover:bg-indigo-700 flex items-center gap-2 transition-colors shadow-sm">
        <i class="bi bi-plus-lg"></i> Add Client
    </a>
    @endcan
</div>

{{-- Search & Filters --}}
<div class="content-card p-4">
    <form method="GET" action="{{ route('clients.index') }}" class="flex flex-col sm:flex-row gap-3">
        <div class="relative flex-1">
            <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
            <input type="text" name="search" placeholder="Search by name, email, company..."
                   value="{{ $filters['search'] ?? '' }}"
                   class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300 focus:border-indigo-400">
        </div>
        <button type="submit" class="bg-indigo-600 text-white px-5 py-2.5 rounded-xl text-sm font-medium hover:bg-indigo-700 transition-colors">
            Search
        </button>
        @if(request()->hasAny(['search']))
        <a href="{{ route('clients.index') }}" class="px-4 py-2.5 border border-gray-200 rounded-xl text-sm text-gray-600 hover:bg-gray-50 transition-colors">
            Clear
        </a>
        @endif
    </form>
</div>

{{-- Table --}}
<div class="content-card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm" id="clientsTable">
            <thead>
                <tr class="border-b bg-gray-50">
                    <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">#</th>
                    <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Client</th>
                    <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Company</th>
                    <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Phone</th>
                    <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Licences</th>
                    <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Tickets</th>
                    <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Created</th>
                    <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($clients as $client)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4 text-gray-400 text-xs">{{ $client->id }}</td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full bg-gradient-to-br from-indigo-400 to-cyan-400 flex items-center justify-center text-white font-bold text-sm flex-shrink-0">
                                {{ strtoupper(substr($client->name, 0, 1)) }}
                            </div>
                            <div>
                                <div class="font-semibold text-gray-800">{{ $client->name }}</div>
                                <div class="text-xs text-gray-400">{{ $client->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-gray-600">{{ $client->company ?? '—' }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $client->phone ?? '—' }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2.5 py-1 bg-blue-50 text-blue-700 rounded-full text-xs font-medium">
                            {{ $client->licences_count ?? $client->licences()->count() }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-2.5 py-1 bg-purple-50 text-purple-700 rounded-full text-xs font-medium">
                            {{ $client->tickets()->count() }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-gray-400 text-xs">{{ $client->created_at->format('d M Y') }}</td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-1">
                            <a href="{{ route('clients.show', $client) }}"
                               class="p-1.5 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" title="View">
                                <i class="bi bi-eye"></i>
                            </a>
                            @can('edit clients')
                            <a href="{{ route('clients.edit', $client) }}"
                               class="p-1.5 text-gray-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            @endcan
                            @can('delete clients')
                            <div x-data="{ open: false }">
                                <button @click="open = true"
                                        class="p-1.5 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                                {{-- Confirm Delete Modal --}}
                                <div x-show="open" x-cloak class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center" style="display:none;">
                                    <div @click.outside="open = false" class="bg-white rounded-2xl p-6 max-w-sm mx-4 shadow-2xl">
                                        <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                            <i class="bi bi-exclamation-triangle-fill text-red-500 text-xl"></i>
                                        </div>
                                        <h3 class="text-center font-bold text-gray-800 mb-2">Delete Client?</h3>
                                        <p class="text-center text-gray-500 text-sm mb-6">
                                            Are you sure you want to delete <strong>{{ $client->name }}</strong>?
                                            This action cannot be undone.
                                        </p>
                                        <div class="flex gap-3">
                                            <button @click="open = false" class="flex-1 py-2.5 border border-gray-200 rounded-xl text-sm font-medium text-gray-700 hover:bg-gray-50">
                                                Cancel
                                            </button>
                                            <form action="{{ route('clients.destroy', $client) }}" method="POST" class="flex-1">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="w-full py-2.5 bg-red-600 text-white rounded-xl text-sm font-medium hover:bg-red-700">
                                                    Delete
                                                </button>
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
                        <i class="bi bi-people text-gray-200 text-5xl block mb-3"></i>
                        <p class="text-gray-400 font-medium">No clients found</p>
                        <p class="text-gray-300 text-sm mt-1">Add your first client to get started</p>
                        @can('create clients')
                        <a href="{{ route('clients.create') }}" class="mt-4 inline-flex items-center gap-2 bg-indigo-600 text-white px-4 py-2 rounded-xl text-sm font-medium hover:bg-indigo-700">
                            <i class="bi bi-plus-lg"></i> Add Client
                        </a>
                        @endcan
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($clients->hasPages())
    <div class="px-6 py-4 border-t">
        {{ $clients->appends(request()->query())->links() }}
    </div>
    @endif
</div>
</div>
@endsection
