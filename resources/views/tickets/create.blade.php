@extends('layouts.app')
@section('title','Create Ticket')
@section('page-title','New Ticket')
@section('breadcrumb','Support / Tickets / New')
@section('content')
<div class="max-w-3xl mx-auto">
    <div class="content-card p-8">
        <div class="flex items-center gap-4 mb-8">
            <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center">
                <i class="bi bi-ticket-fill text-indigo-600 text-xl"></i>
            </div>
            <div>
                <h2 class="text-xl font-bold text-gray-800">Open New Support Ticket</h2>
                <p class="text-gray-400 text-sm">Fill in the details to create a new support ticket.</p>
            </div>
        </div>

        <form action="{{ route('tickets.store') }}" method="POST" x-data="{ loading: false, clientId: '{{ old('client_id') }}', licences: [] }"
              @submit="loading = true"
              x-init="if(clientId) fetchLicences(clientId)">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                {{-- Client --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Client <span class="text-red-500">*</span></label>
                    <select name="client_id" required x-model="clientId" @change="fetchLicences(clientId)"
                            class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                        <option value="">— Select Client —</option>
                        @foreach($clients as $client)
                        <option value="{{ $client->id }}" {{ old('client_id') == $client->id ? 'selected' : '' }}>{{ $client->name }}</option>
                        @endforeach
                    </select>
                    @error('client_id') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                {{-- Licence (dynamic) --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Related Licence <span class="text-gray-400">(optional)</span></label>
                    <select name="licence_id"
                            class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                        <option value="">— None —</option>
                        <template x-for="lic in licences" :key="lic.id">
                            <option :value="lic.id" :selected="lic.id == {{ old('licence_id', 0) }}"
                                    x-text="lic.product ? lic.product.name + ' (' + lic.licence_key + ')' : lic.licence_key"></option>
                        </template>
                    </select>
                </div>

                {{-- Subject --}}
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Subject <span class="text-red-500">*</span></label>
                    <input type="text" name="subject" value="{{ old('subject') }}" required placeholder="Brief description of the issue"
                           class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300 {{ $errors->has('subject') ? 'border-red-400 bg-red-50' : '' }}">
                    @error('subject') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                {{-- Description --}}
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Description <span class="text-red-500">*</span></label>
                    <textarea name="description" rows="5" required placeholder="Describe the issue in detail..."
                              class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300 resize-none {{ $errors->has('description') ? 'border-red-400 bg-red-50' : '' }}">{{ old('description') }}</textarea>
                    @error('description') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                {{-- Priority --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Priority <span class="text-red-500">*</span></label>
                    <select name="priority" required class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                        @foreach($priorities as $val => $label)
                        <option value="{{ $val }}" {{ old('priority') === $val ? 'selected' : ($val === 'medium' && !old('priority') ? 'selected' : '') }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Category --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Category <span class="text-red-500">*</span></label>
                    <select name="category" required class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                        @foreach($categories as $val => $label)
                        <option value="{{ $val }}" {{ old('category') === $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Assigned To --}}
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Assign to Technician</label>
                    <select name="assigned_to" class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                        <option value="">— Unassigned —</option>
                        @foreach($techs as $tech)
                        <option value="{{ $tech->id }}" {{ old('assigned_to') == $tech->id ? 'selected' : '' }}>{{ $tech->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 mt-8 pt-6 border-t">
                <a href="{{ route('tickets.index') }}" class="px-5 py-2.5 border border-gray-200 rounded-xl text-sm font-medium text-gray-700 hover:bg-gray-50">Cancel</a>
                <button type="submit" :disabled="loading" class="bg-indigo-600 text-white px-6 py-2.5 rounded-xl text-sm font-semibold hover:bg-indigo-700 flex items-center gap-2">
                    <span x-show="!loading"><i class="bi bi-ticket-fill mr-1"></i> Create Ticket</span>
                    <span x-show="loading" class="flex items-center gap-2">
                        <svg class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="white" stroke-width="4"></circle><path class="opacity-75" fill="white" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                        Creating...
                    </span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function fetchLicences(clientId) {
    if (!clientId) { return; }
    fetch(`/api/clients/${clientId}/licences`)
        .then(r => r.json())
        .then(data => {
            // Alpine-scoped update via custom event
            document.dispatchEvent(new CustomEvent('licences-loaded', { detail: data }));
        });
}

// Patch Alpine component
document.addEventListener('licences-loaded', function(e) {
    // Find Alpine component and update
    const el = document.querySelector('[x-data]');
    if (el && el._x_dataStack) {
        el._x_dataStack[0].licences = e.detail;
    }
});
</script>
@endpush
