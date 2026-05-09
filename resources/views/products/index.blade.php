@extends('layouts.app')
@section('title','Products')
@section('page-title','Product Management')
@section('breadcrumb','CRM / Products')
@section('content')
<div class="space-y-4">
    <div class="flex items-center justify-between">
        <h2 class="text-xl font-bold text-gray-800">Products</h2>
        @can('create products')
        <a href="{{ route('products.create') }}" class="bg-indigo-600 text-white px-4 py-2.5 rounded-xl text-sm font-semibold hover:bg-indigo-700 flex items-center gap-2">
            <i class="bi bi-plus-lg"></i> Add Product
        </a>
        @endcan
    </div>

    <div class="content-card p-4">
        <form method="GET" class="flex flex-wrap gap-3">
            <div class="relative flex-1">
                <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                <input type="text" name="search" placeholder="Search products..." value="{{ request('search') }}"
                       class="w-full pl-9 pr-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
            </div>
            <select name="type" class="border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                <option value="">All Types</option>
                @foreach($types as $val => $label)
                <option value="{{ $val }}" {{ request('type') === $val ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="bg-indigo-600 text-white px-4 py-2.5 rounded-xl text-sm font-medium hover:bg-indigo-700">Filter</button>
            <a href="{{ route('products.index') }}" class="px-4 py-2.5 border border-gray-200 rounded-xl text-sm text-gray-600 hover:bg-gray-50">Clear</a>
        </form>
    </div>

    <div class="content-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="border-b bg-gray-50">
                    <tr>
                        <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase">Product Name</th>
                        <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase">Type</th>
                        <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase">Price</th>
                        <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase">Status</th>
                        <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($products as $product)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="font-semibold text-gray-800">{{ $product->name }}</div>
                            <div class="text-xs text-gray-400 mt-1 line-clamp-1">{{ $product->description }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2.5 py-1 bg-blue-50 text-blue-700 rounded-full text-xs font-medium">
                                {{ $product->getTypeLabel() }}
                            </span>
                        </td>
                        <td class="px-6 py-4 font-mono text-gray-700">${{ number_format($product->price, 2) }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $product->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                {{ $product->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-1">
                                <a href="{{ route('products.show', $product) }}" class="p-1.5 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" title="View">
                                    <i class="bi bi-eye"></i>
                                </a>
                                @can('edit products')
                                <a href="{{ route('products.edit', $product) }}" class="p-1.5 text-gray-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                @endcan
                                @can('delete products')
                                <div x-data="{ open: false }">
                                    <button @click="open = true" class="p-1.5 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                    <div x-show="open" x-cloak class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center" style="display:none;">
                                        <div @click.outside="open = false" class="bg-white rounded-2xl p-6 max-w-sm mx-4 shadow-2xl">
                                            <h3 class="font-bold text-gray-800 text-center mb-2">Delete Product?</h3>
                                            <p class="text-gray-500 text-sm text-center mb-5">Delete <strong>{{ $product->name }}</strong>?</p>
                                            <div class="flex gap-3">
                                                <button @click="open = false" class="flex-1 py-2.5 border rounded-xl text-sm">Cancel</button>
                                                <form action="{{ route('products.destroy', $product) }}" method="POST" class="flex-1">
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
                    <tr><td colspan="5" class="px-6 py-16 text-center text-gray-400">No products found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($products->hasPages())
        <div class="px-6 py-4 border-t">{{ $products->links() }}</div>
        @endif
    </div>
</div>
@endsection
