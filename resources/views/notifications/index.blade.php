@extends('layouts.app')
@section('title','Notifications')
@section('page-title','Notifications')
@section('breadcrumb','Home / Notifications')

@section('content')
<div class="max-w-4xl mx-auto space-y-4">
    <div class="flex items-center justify-between mb-2">
        <h2 class="text-xl font-bold text-gray-800">Your Notifications</h2>
        @if($notifications->count() > 0)
        <form action="{{ route('notifications.read-all') }}" method="POST">
            @csrf
            <button type="submit" class="text-sm text-indigo-600 hover:text-indigo-800 font-medium">Mark all as read</button>
        </form>
        @endif
    </div>

    @if(session('success'))
        <div class="bg-green-50 text-green-700 p-4 rounded-xl text-sm mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="content-card overflow-hidden">
        @if($notifications->count() > 0)
            <div class="divide-y divide-gray-100">
                @foreach($notifications as $notification)
                    <div class="p-4 {{ is_null($notification->read_at) ? 'bg-indigo-50/30' : 'hover:bg-gray-50' }} transition-colors flex items-start gap-4 group">
                        <div class="flex-shrink-0 mt-1">
                            @if(str_contains($notification->type, 'Ticket'))
                                <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600">
                                    <i class="bi bi-ticket-fill"></i>
                                </div>
                            @elseif(str_contains($notification->type, 'Licence'))
                                <div class="w-10 h-10 rounded-full bg-amber-100 flex items-center justify-center text-amber-600">
                                    <i class="bi bi-key-fill"></i>
                                </div>
                            @else
                                <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-600">
                                    <i class="bi bi-bell-fill"></i>
                                </div>
                            @endif
                        </div>
                        <div class="flex-1">
                            <h4 class="text-sm font-semibold {{ is_null($notification->read_at) ? 'text-gray-900' : 'text-gray-700' }}">
                                {{ $notification->title }}
                            </h4>
                            <p class="text-sm text-gray-500 mt-0.5">{{ $notification->message }}</p>
                            <div class="text-xs text-gray-400 mt-2 flex items-center gap-3">
                                <span><i class="bi bi-clock"></i> {{ $notification->created_at->diffForHumans() }}</span>
                                @if(is_null($notification->read_at))
                                    <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-medium bg-indigo-100 text-indigo-800">New</span>
                                @endif
                            </div>
                        </div>
                        <div class="flex-shrink-0 flex items-center gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                            @if($notification->link)
                                <a href="{{ $notification->link }}" class="p-2 text-gray-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg">
                                    <i class="bi bi-box-arrow-up-right"></i>
                                </a>
                            @endif
                            <form action="{{ route('notifications.destroy', $notification) }}" method="POST">
                                @csrf @method('DELETE')
                                <button type="submit" class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
            @if($notifications->hasPages())
                <div class="px-6 py-4 border-t border-gray-100">
                    {{ $notifications->links() }}
                </div>
            @endif
        @else
            <div class="p-16 text-center">
                <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="bi bi-bell-slash text-gray-300 text-3xl"></i>
                </div>
                <h3 class="text-lg font-medium text-gray-800">All caught up!</h3>
                <p class="text-gray-400 text-sm mt-1">You don't have any notifications right now.</p>
            </div>
        @endif
    </div>
</div>
@endsection
