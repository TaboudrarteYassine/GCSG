@extends('layouts.app')
@section('title', '#' . $ticket->ticket_number)
@section('page-title', 'Ticket #' . $ticket->ticket_number)
@section('breadcrumb', 'Support / Tickets / ' . $ticket->ticket_number)
@section('content')
<div class="space-y-6">

    {{-- Back + Actions --}}
    <div class="flex items-center justify-between">
        <a href="{{ route('tickets.index') }}" class="flex items-center gap-2 text-gray-500 hover:text-gray-700 text-sm font-medium">
            <i class="bi bi-arrow-left"></i> Back to Tickets
        </a>
        <div class="flex gap-2">
            @can('edit tickets')
            <a href="{{ route('tickets.edit', $ticket) }}" class="border border-indigo-200 text-indigo-600 px-4 py-2 rounded-xl text-sm font-medium hover:bg-indigo-50 flex items-center gap-2">
                <i class="bi bi-pencil"></i> Edit
            </a>
            @endcan
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- ═══════════════════════════════════════════════════════════ --}}
        {{-- MAIN: Timeline + Notes --}}
        {{-- ═══════════════════════════════════════════════════════════ --}}
        <div class="lg:col-span-2 space-y-5">

            {{-- Ticket Header Card --}}
            <div class="content-card p-6">
                <div class="flex items-start justify-between gap-4">
                    <div class="flex-1">
                        <h2 class="text-xl font-bold text-gray-800">{{ $ticket->subject }}</h2>
                        <div class="flex flex-wrap items-center gap-2 mt-2">
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold priority-{{ $ticket->priority }}">
                                <i class="bi bi-flag-fill mr-1"></i>{{ ucfirst($ticket->priority) }} Priority
                            </span>
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold status-{{ $ticket->status }}">
                                {{ str_replace('_', ' ', ucfirst($ticket->status)) }}
                            </span>
                            <span class="px-2.5 py-1 bg-gray-100 text-gray-600 rounded-full text-xs font-medium">
                                {{ ucfirst($ticket->category) }}
                            </span>
                            @if($ticket->isOverdue())
                            <span class="px-2.5 py-1 bg-red-100 text-red-700 rounded-full text-xs font-semibold animate-pulse">
                                <i class="bi bi-exclamation-triangle-fill mr-1"></i>OVERDUE
                            </span>
                            @endif
                        </div>
                    </div>
                    <span class="font-mono text-xs bg-gray-100 text-gray-500 px-3 py-1.5 rounded-lg">{{ $ticket->ticket_number }}</span>
                </div>
                <div class="mt-5 p-4 bg-gray-50 rounded-xl">
                    <p class="text-sm text-gray-700 leading-relaxed whitespace-pre-wrap">{{ $ticket->description }}</p>
                </div>
            </div>

            {{-- ═══════ TIMELINE ═══════ --}}
            <div class="content-card p-6">
                <h3 class="font-semibold text-gray-800 mb-6 flex items-center gap-2">
                    <i class="bi bi-clock-history text-indigo-500"></i> Activity Timeline
                </h3>

                <div class="relative timeline-line space-y-6 pl-10">
                    @foreach($ticket->notes as $note)
                    <div class="relative">
                        {{-- Icon bullet --}}
                        <div class="absolute -left-10 w-9 h-9 rounded-full flex items-center justify-center flex-shrink-0
                            {{ $note->type === 'status_change' ? 'bg-yellow-100' : ($note->type === 'assignment' ? 'bg-blue-100' : ($note->type === 'resolution' ? 'bg-green-100' : 'bg-gray-100')) }}">
                            <i class="bi
                                {{ $note->type === 'status_change' ? 'bi-arrow-right-circle-fill text-yellow-500' : '' }}
                                {{ $note->type === 'assignment' ? 'bi-person-check-fill text-blue-500' : '' }}
                                {{ $note->type === 'resolution' ? 'bi-check-circle-fill text-green-500' : '' }}
                                {{ $note->type === 'comment' ? 'bi-chat-left-fill text-gray-400' : '' }}
                                text-sm"></i>
                        </div>

                        <div class="{{ $note->is_internal ? 'bg-amber-50 border border-amber-200' : 'bg-white border border-gray-100' }} rounded-xl p-4 shadow-sm">
                            <div class="flex items-center justify-between mb-2">
                                <div class="flex items-center gap-2">
                                    <div class="w-7 h-7 rounded-full bg-gradient-to-br from-indigo-400 to-cyan-400 flex items-center justify-center text-white text-xs font-bold">
                                        {{ strtoupper(substr($note->user->name, 0, 1)) }}
                                    </div>
                                    <span class="text-sm font-semibold text-gray-800">{{ $note->user->name }}</span>
                                    <span class="text-xs px-2 py-0.5 bg-gray-100 text-gray-500 rounded-full capitalize">{{ str_replace('_', ' ', $note->type) }}</span>
                                    @if($note->is_internal)
                                        <span class="text-xs px-2 py-0.5 bg-amber-100 text-amber-700 rounded-full">Internal</span>
                                    @endif
                                </div>
                                <span class="text-xs text-gray-400">{{ $note->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="text-sm text-gray-700 leading-relaxed whitespace-pre-wrap">{{ $note->note }}</p>
                            @if($note->old_status && $note->new_status)
                            <div class="mt-2 flex items-center gap-2 text-xs text-gray-500">
                                <span class="status-{{ $note->old_status }} px-2 py-0.5 rounded-full">{{ str_replace('_', ' ', ucfirst($note->old_status)) }}</span>
                                <i class="bi bi-arrow-right"></i>
                                <span class="status-{{ $note->new_status }} px-2 py-0.5 rounded-full">{{ str_replace('_', ' ', ucfirst($note->new_status)) }}</span>
                            </div>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>

                {{-- Add Note Form --}}
                @if(in_array($ticket->status, ['open', 'in_progress']) || auth()->user()->hasRole('admin'))
                <div class="mt-8 pt-6 border-t">
                    <h4 class="font-semibold text-gray-700 mb-4 flex items-center gap-2">
                        <i class="bi bi-plus-circle text-indigo-500"></i> Add Note / Update
                    </h4>
                    <form action="{{ route('tickets.notes.store', $ticket) }}" method="POST" x-data="{ loading: false, internal: false }" @submit="loading = true">
                        @csrf
                        <textarea name="note" required rows="4" placeholder="Add a note, update, or resolution..."
                                  class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300 resize-none"></textarea>
                        <div class="flex items-center justify-between mt-3">
                            <label class="flex items-center gap-2 text-sm text-gray-600 cursor-pointer">
                                <input type="checkbox" name="is_internal" x-model="internal"
                                       class="rounded border-gray-300 text-amber-500">
                                <span :class="internal ? 'text-amber-600 font-medium' : ''">Internal note only</span>
                            </label>
                            <button type="submit" :disabled="loading"
                                    class="bg-indigo-600 text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-indigo-700 flex items-center gap-2">
                                <span x-show="!loading"><i class="bi bi-send-fill mr-1"></i>Post Note</span>
                                <span x-show="loading" class="flex items-center gap-2">
                                    <svg class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="white" stroke-width="4"></circle><path class="opacity-75" fill="white" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                                    Posting...
                                </span>
                            </button>
                        </div>
                    </form>
                </div>
                @endif
            </div>
        </div>

        {{-- ═══════════════════════════════════════════════════════════ --}}
        {{-- SIDEBAR: Details + Quick Actions --}}
        {{-- ═══════════════════════════════════════════════════════════ --}}
        <div class="space-y-5">

            {{-- Quick Status Update --}}
            @can('edit tickets')
            <div class="content-card p-5">
                <h3 class="font-semibold text-gray-700 mb-4 text-sm flex items-center gap-2">
                    <i class="bi bi-lightning-fill text-yellow-500"></i> Quick Actions
                </h3>
                <form action="{{ route('tickets.update', $ticket) }}" method="POST" class="space-y-3">
                    @csrf @method('PUT')
                    {{-- Keep all required fields --}}
                    <input type="hidden" name="client_id" value="{{ $ticket->client_id }}">
                    <input type="hidden" name="subject" value="{{ $ticket->subject }}">
                    <input type="hidden" name="description" value="{{ $ticket->description }}">
                    <input type="hidden" name="priority" value="{{ $ticket->priority }}">
                    <input type="hidden" name="category" value="{{ $ticket->category }}">

                    <div>
                        <label class="block text-xs font-medium text-gray-500 mb-1.5 uppercase">Change Status</label>
                        <select name="status" class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                            @foreach($statuses as $val => $label)
                            <option value="{{ $val }}" {{ $ticket->status === $val ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-500 mb-1.5 uppercase">Assign To</label>
                        <select name="assigned_to" class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                            <option value="">Unassigned</option>
                            @foreach($techs as $tech)
                            <option value="{{ $tech->id }}" {{ $ticket->assigned_to == $tech->id ? 'selected' : '' }}>{{ $tech->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="w-full bg-indigo-600 text-white py-2.5 rounded-xl text-sm font-semibold hover:bg-indigo-700">
                        Update Ticket
                    </button>
                </form>
            </div>
            @endcan

            {{-- Ticket Details --}}
            <div class="content-card p-5">
                <h3 class="font-semibold text-gray-700 mb-4 text-sm flex items-center gap-2">
                    <i class="bi bi-info-circle text-blue-500"></i> Details
                </h3>
                <dl class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <dt class="text-gray-400">Client</dt>
                        <dd class="font-medium text-gray-800">
                            <a href="{{ route('clients.show', $ticket->client) }}" class="hover:text-indigo-600">{{ $ticket->client->name }}</a>
                        </dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-400">Created by</dt>
                        <dd class="font-medium text-gray-800">{{ $ticket->creator->name }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-400">Assigned to</dt>
                        <dd class="font-medium text-gray-800">{{ $ticket->assignee?->name ?? '—' }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-400">Category</dt>
                        <dd class="font-medium text-gray-800">{{ ucfirst($ticket->category) }}</dd>
                    </div>
                    @if($ticket->licence)
                    <div class="flex justify-between">
                        <dt class="text-gray-400">Licence</dt>
                        <dd class="font-mono text-xs text-gray-700">{{ $ticket->licence->licence_key }}</dd>
                    </div>
                    @endif
                    <div class="flex justify-between">
                        <dt class="text-gray-400">Created</dt>
                        <dd class="text-gray-600">{{ $ticket->created_at->format('d M Y H:i') }}</dd>
                    </div>
                    @if($ticket->resolved_at)
                    <div class="flex justify-between">
                        <dt class="text-gray-400">Resolved</dt>
                        <dd class="text-green-600 font-medium">{{ $ticket->resolved_at->format('d M Y H:i') }}</dd>
                    </div>
                    @endif
                    <div class="flex justify-between">
                        <dt class="text-gray-400">Notes</dt>
                        <dd class="font-medium text-gray-800">{{ $ticket->notes->count() }}</dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
</div>
@endsection
