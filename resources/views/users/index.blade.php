@extends('layouts.app')
@section('title','Users')
@section('page-title','User Management')
@section('breadcrumb','Administration / Users')
@section('content')
<div class="space-y-4">
    <div class="flex items-center justify-between">
        <h2 class="text-xl font-bold text-gray-800">Team Members</h2>
        <a href="{{ route('users.create') }}" class="bg-indigo-600 text-white px-4 py-2.5 rounded-xl text-sm font-semibold hover:bg-indigo-700 flex items-center gap-2">
            <i class="bi bi-person-plus-fill"></i> Add User
        </a>
    </div>

    <div class="content-card p-4">
        <form method="GET" class="flex gap-3">
            <div class="relative flex-1">
                <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                <input type="text" name="search" placeholder="Search users..." value="{{ request('search') }}"
                       class="w-full pl-9 pr-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
            </div>
            <select name="role" class="border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none">
                <option value="">All Roles</option>
                @foreach($roles as $role)
                <option value="{{ $role->name }}" {{ request('role') === $role->name ? 'selected' : '' }}>{{ ucfirst(str_replace('_',' ',$role->name)) }}</option>
                @endforeach
            </select>
            <button type="submit" class="bg-indigo-600 text-white px-4 py-2.5 rounded-xl text-sm font-medium hover:bg-indigo-700">Filter</button>
        </form>
    </div>

    <div class="content-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="border-b bg-gray-50">
                    <tr>
                        <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase">User</th>
                        <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase">Role</th>
                        <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase">Status</th>
                        <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase">Joined</th>
                        <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($users as $user)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-indigo-400 to-cyan-400 flex items-center justify-center text-white font-bold">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <div class="font-semibold text-gray-800">{{ $user->name }}</div>
                                    <div class="text-xs text-gray-400">{{ $user->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            @foreach($user->roles as $role)
                            <span class="px-2.5 py-1 bg-indigo-50 text-indigo-700 rounded-full text-xs font-medium capitalize">
                                {{ str_replace('_', ' ', $role->name) }}
                            </span>
                            @endforeach
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $user->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                {{ $user->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-xs text-gray-400">{{ $user->created_at->format('d M Y') }}</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-1">
                                <a href="{{ route('users.edit', $user) }}" class="p-1.5 text-gray-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('users.toggle-active', $user) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="p-1.5 text-gray-400 {{ $user->is_active ? 'hover:text-red-600 hover:bg-red-50' : 'hover:text-green-600 hover:bg-green-50' }} rounded-lg transition-colors" title="{{ $user->is_active ? 'Deactivate' : 'Activate' }}">
                                        <i class="bi {{ $user->is_active ? 'bi-person-x-fill' : 'bi-person-check-fill' }}"></i>
                                    </button>
                                </form>
                                @if(auth()->id() !== $user->id)
                                <div x-data="{ open: false }">
                                    <button @click="open = true" class="p-1.5 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                    <div x-show="open" x-cloak class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center" style="display:none;">
                                        <div @click.outside="open = false" class="bg-white rounded-2xl p-6 max-w-sm mx-4 shadow-2xl">
                                            <h3 class="font-bold text-gray-800 text-center mb-2">Delete User?</h3>
                                            <p class="text-gray-500 text-sm text-center mb-5">Delete <strong>{{ $user->name }}</strong>?</p>
                                            <div class="flex gap-3">
                                                <button @click="open = false" class="flex-1 py-2.5 border rounded-xl text-sm">Cancel</button>
                                                <form action="{{ route('users.destroy', $user) }}" method="POST" class="flex-1">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="w-full py-2.5 bg-red-600 text-white rounded-xl text-sm">Delete</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="px-6 py-16 text-center text-gray-400">No users found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($users->hasPages())
        <div class="px-6 py-4 border-t">{{ $users->links() }}</div>
        @endif
    </div>
</div>
@endsection
