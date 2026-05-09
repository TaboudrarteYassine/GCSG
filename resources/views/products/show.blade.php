@extends('layouts.app')
@section('title', $product->name)
@section('page-title', $product->name)
@section('breadcrumb', 'CRM / Products / ' . $product->name)
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <a href="{{ route('products.index') }}" class="flex items-center gap-2 text-gray-500 hover:text-gray-700 text-sm font-medium">
            <i class="bi bi-arrow-left"></i> Back to Products
        </a>
        @can('edit products')
        <a href="{{ route('products.edit', $product) }}" class="bg-indigo-600 text-white px-4 py-2 rounded-xl text-sm font-medium hover:bg-indigo-700 flex items-center gap-2">
            <i class="bi bi-pencil"></i> Edit Product
        </a>
        @endcan
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-1">
            <div class="content-card p-6">
                <div class="w-16 h-16 rounded-2xl bg-indigo-50 flex items-center justify-center mb-4">
                    <i class="bi bi-box-seam text-indigo-500 text-3xl"></i>
                </div>
                <h2 class="text-xl font-bold text-gray-800">{{ $product->name }}</h2>
                <span class="inline-block mt-2 px-2.5 py-1 bg-blue-50 text-blue-700 rounded-full text-xs font-medium">{{ $product->getTypeLabel() }}</span>
                <p class="text-gray-600 text-sm mt-4">{{ $product->description ?: 'No description provided.' }}</p>
                <div class="mt-6 pt-6 border-t space-y-4">
                    <div class="flex justify-between items-center">
                        <span class="text-gray-500 text-sm">Price</span>
                        <span class="font-mono font-medium text-gray-800">${{ number_format($product->price, 2) }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-500 text-sm">Status</span>
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $product->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">{{ $product->is_active ? 'Active' : 'Inactive' }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-500 text-sm">Total Licences</span>
                        <span class="font-medium text-gray-800">{{ $product->licences->count() }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="lg:col-span-2">
            <div class="content-card">
                <div class="px-6 py-4 border-b flex items-center justify-between">
                    <h3 class="font-semibold text-gray-800">Licences for this Product</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 border-b">
                            <tr>
                                <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Licence Key</th>
                                <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Client</th>
                                <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Status</th>
                                <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Expiry</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse($product->licences as $lic)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4"><span class="font-mono text-xs bg-gray-100 px-2 py-1 rounded text-gray-700">{{ $lic->licence_key }}</span></td>
                                <td class="px-6 py-4"><a href="{{ route('clients.show', $lic->client) }}" class="font-medium text-indigo-600">{{ $lic->client->name }}</a></td>
                                <td class="px-6 py-4"><span class="px-2 py-1 rounded-full text-xs font-semibold {{ $lic->status === 'active' ? 'bg-green-100 text-green-700' : ($lic->status === 'expired' ? 'bg-red-100 text-red-700' : ($lic->status === 'expiring_soon' ? 'bg-amber-100 text-amber-700' : 'bg-gray-100 text-gray-600')) }}">{{ ucfirst(str_replace('_', ' ', $lic->status)) }}</span></td>
                                <td class="px-6 py-4 text-xs {{ $lic->status === 'expired' ? 'text-red-500' : 'text-gray-500' }}">{{ $lic->expiry_date->format('d M Y') }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="px-6 py-8 text-center text-gray-400">No licences issued for this product yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
