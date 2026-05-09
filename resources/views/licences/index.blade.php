@extends('layouts.app')
@section('title','Licences')
@section('page-title','Licence Management')
@section('breadcrumb','CRM / Licences')
@section('content')
<div class="space-y-4">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold text-gray-800">Licences</h2>
            <p class="text-gray-400 text-sm mt-0.5">{{ $licences->total() }} licences total</p>
        </div>
        @can('create licences')
        <a href="{{ route('licences.create') }}" class="bg-indigo-600 text-white px-4 py-2.5 rounded-xl text-sm font-semibold hover:bg-indigo-700 flex items-center gap-2 shadow-sm">
            <i class="bi bi-plus-lg"></i> Add Licence
        </a>
        @endcan
    </div>

    {{-- Status Summary Cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
        @foreach([
            ['all', 'All', $licences->total(), 'bg-indigo-50', 'text-indigo-600'],
            ['active', 'Active', $licences->where('status','active')->count(), 'bg-green-50', 'text-green-600'],
            ['expiring_soon', 'Expiring Soon', $licences->where('status','expiring_soon')->count(), 'bg-amber-50', 'text-amber-600'],
            ['expired', 'Expired', $licences->where('status','expired')->count(), 'bg-red-50', 'text-red-600'],
        ] as [$status, $label, $count, $bg, $color])
        <a href="{{ $status === 'all' ? route('licences.index') : route('licences.index', ['status' => $status]) }}"
           class="content-card p-4 text-center hover:shadow-md transition-shadow {{ ($filters['status'] ?? '') === $status || ($status === 'all' && !isset($filters['status'])) ? 'ring-2 ring-indigo-400' : '' }}">
            <div class="text-2xl font-bold {{ $color }}">{{ $count }}</div>
            <div class="text-xs text-gray-500 mt-1">{{ $label }}</div>
        </a>
        @endforeach
    </div>

    {{-- Filters --}}
    <div class="content-card p-4">
        <form method="GET" class="flex flex-wrap gap-3">
            <div class="relative flex-1 min-w-48">
                <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                <input type="text" name="search" placeholder="Search licence key, client, product..." value="{{ $filters['search'] ?? '' }}"
                       class="w-full pl-9 pr-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
            </div>
            <select name="status" class="border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                <option value="">All Status</option>
                @foreach($statuses as $val => $label)
                <option value="{{ $val }}" {{ ($filters['status'] ?? '') === $val ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
            <select name="client_id" class="border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                <option value="">All Clients</option>
                @foreach($clients as $client)
                <option value="{{ $client->id }}" {{ ($filters['client_id'] ?? '') == $client->id ? 'selected' : '' }}>{{ $client->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="bg-indigo-600 text-white px-4 py-2.5 rounded-xl text-sm font-medium hover:bg-indigo-700">Filter</button>
            <a href="{{ route('licences.index') }}" class="px-4 py-2.5 border border-gray-200 rounded-xl text-sm text-gray-600 hover:bg-gray-50">Clear</a>
        </form>
    </div>

    {{-- Table --}}
    <div class="content-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="border-b bg-gray-50">
                    <tr>
                        <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase">Licence Key</th>
                        <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase">Client</th>
                        <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase">Product</th>
                        <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase">Seats</th>
                        <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase">Purchase</th>
                        <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase">Expires</th>
                        <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase">Status</th>
                        <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($licences as $lic)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4">
                            <span class="font-mono text-xs bg-gray-100 text-gray-700 px-2 py-1 rounded">{{ $lic->licence_key }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <a href="{{ route('clients.show', $lic->client) }}" class="font-medium text-gray-800 hover:text-indigo-600">{{ $lic->client->name }}</a>
                        </td>
                        <td class="px-6 py-4 text-gray-600">{{ $lic->product->name }}</td>
                        <td class="px-6 py-4 text-gray-600 text-center">{{ $lic->seats }}</td>
                        <td class="px-6 py-4 text-gray-500 text-xs">{{ $lic->purchase_date->format('d M Y') }}</td>
                        <td class="px-6 py-4 text-xs {{ $lic->status === 'expired' ? 'text-red-600 font-semibold' : ($lic->status === 'expiring_soon' ? 'text-amber-600 font-semibold' : 'text-gray-500') }}">
                            {{ $lic->expiry_date->format('d M Y') }}
                            @if($lic->status !== 'expired')
                                <div class="text-xs {{ $lic->getDaysUntilExpiry() < 0 ? 'text-red-500' : 'text-gray-400' }}">
                                    {{ $lic->getDaysUntilExpiry() }}d left
                                </div>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold
                                {{ $lic->status === 'active' ? 'bg-green-100 text-green-700' : ($lic->status === 'expired' ? 'bg-red-100 text-red-700' : ($lic->status === 'expiring_soon' ? 'bg-amber-100 text-amber-700' : 'bg-gray-100 text-gray-600')) }}">
                                {{ ucfirst(str_replace('_', ' ', $lic->status)) }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-1">
                                <a href="{{ route('licences.show', $lic) }}" class="p-1.5 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" title="View">
                                    <i class="bi bi-eye"></i>
                                </a>
                                @can('edit licences')
                                <a href="{{ route('licences.edit', $lic) }}" class="p-1.5 text-gray-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                @endcan
                                @can('delete licences')
                                <div x-data="{ open: false }">
                                    <button @click="open = true" class="p-1.5 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                    <div x-show="open" x-cloak class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center" style="display:none;">
                                        <div @click.outside="open = false" class="bg-white rounded-2xl p-6 max-w-sm mx-4 shadow-2xl">
                                            <h3 class="font-bold text-gray-800 text-center mb-2">Delete Licence?</h3>
                                            <p class="text-gray-500 text-sm text-center mb-5 font-mono text-xs">{{ $lic->licence_key }}</p>
                                            <div class="flex gap-3">
                                                <button @click="open = false" class="flex-1 py-2.5 border rounded-xl text-sm">Cancel</button>
                                                <form action="{{ route('licences.destroy', $lic) }}" method="POST" class="flex-1">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="w-full py-2.5 bg-red-600 text-white rounded-xl text-sm">Delete</button>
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
                            <i class="bi bi-key text-gray-200 text-5xl block mb-3"></i>
                            <p class="text-gray-400 font-medium">No licences found</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($licences->hasPages())
        <div class="px-6 py-4 border-t">{{ $licences->appends(request()->query())->links() }}</div>
        @endif
    </div>
</div>
@endsection
