@extends('layouts.app')
@section('title','Add Licence')
@section('page-title','Add Licence')
@section('breadcrumb','CRM / Licences / Add')
@section('content')
<div class="max-w-2xl mx-auto">
    <div class="content-card p-8">
        <div class="flex items-center gap-4 mb-8">
            <div class="w-12 h-12 bg-amber-100 rounded-xl flex items-center justify-center">
                <i class="bi bi-key-fill text-amber-600 text-xl"></i>
            </div>
            <div>
                <h2 class="text-xl font-bold text-gray-800">New Licence</h2>
                <p class="text-gray-400 text-sm">Assign a product licence to a client.</p>
            </div>
        </div>

        <form action="{{ route('licences.store') }}" method="POST" x-data="{ loading: false }" @submit="loading = true">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Client <span class="text-red-500">*</span></label>
                    <select name="client_id" required class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                        <option value="">— Select Client —</option>
                        @foreach($clients as $client)
                        <option value="{{ $client->id }}" {{ (old('client_id', request('client_id'))) == $client->id ? 'selected' : '' }}>{{ $client->name }}</option>
                        @endforeach
                    </select>
                    @error('client_id') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Product <span class="text-red-500">*</span></label>
                    <select name="product_id" required class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                        <option value="">— Select Product —</option>
                        @foreach($products as $product)
                        <option value="{{ $product->id }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>{{ $product->name }}</option>
                        @endforeach
                    </select>
                    @error('product_id') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Licence Key <span class="text-red-500">*</span></label>
                    <div class="flex gap-2">
                        <input type="text" name="licence_key" id="licence_key" value="{{ old('licence_key', $generatedKey) }}" required
                               class="flex-1 border border-gray-200 rounded-xl px-4 py-3 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-indigo-300">
                        <button type="button" onclick="generateKey()"
                                class="px-4 py-3 bg-gray-100 text-gray-600 rounded-xl text-sm font-medium hover:bg-gray-200 transition-colors whitespace-nowrap">
                            <i class="bi bi-arrow-repeat mr-1"></i> Generate
                        </button>
                    </div>
                    @error('licence_key') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Purchase Date <span class="text-red-500">*</span></label>
                    <input type="date" name="purchase_date" value="{{ old('purchase_date', now()->toDateString()) }}" required
                           class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                    @error('purchase_date') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Expiry Date <span class="text-red-500">*</span></label>
                    <input type="date" name="expiry_date" value="{{ old('expiry_date') }}" required
                           class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                    @error('expiry_date') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Number of Seats <span class="text-red-500">*</span></label>
                    <input type="number" name="seats" value="{{ old('seats', 1) }}" min="1" required
                           class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Notes</label>
                    <textarea name="notes" rows="3" class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300 resize-none">{{ old('notes') }}</textarea>
                </div>
            </div>
            <div class="flex items-center justify-end gap-3 mt-8 pt-6 border-t">
                <a href="{{ route('licences.index') }}" class="px-5 py-2.5 border border-gray-200 rounded-xl text-sm font-medium text-gray-700 hover:bg-gray-50">Cancel</a>
                <button type="submit" :disabled="loading" class="bg-indigo-600 text-white px-6 py-2.5 rounded-xl text-sm font-semibold hover:bg-indigo-700 flex items-center gap-2">
                    <span x-show="!loading"><i class="bi bi-check-lg mr-1"></i> Create Licence</span>
                    <span x-show="loading" class="flex items-center gap-2"><svg class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="white" stroke-width="4"></circle><path class="opacity-75" fill="white" d="M4 12a8 8 0 018-8v8H4z"></path></svg>Creating...</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
@push('scripts')
<script>
function generateKey() {
    fetch('{{ route('licences.generate-key') }}')
        .then(r => r.json())
        .then(data => { document.getElementById('licence_key').value = data.key; });
}
</script>
@endpush
