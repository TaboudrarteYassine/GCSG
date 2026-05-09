<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'GCSG') — Smart Licence & Support System</title>
    <meta name="description" content="Global Cyber Security Group — Smart Licence & Support Management System">

    {{-- Tailwind CSS CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        navy: {
                            50: '#eef2ff',
                            100: '#e0e7ff',
                            200: '#c7d2fe',
                            300: '#a5b4fc',
                            400: '#818cf8',
                            500: '#6366f1',
                            600: '#1e3a5f',
                            700: '#163055',
                            800: '#0f2447',
                            900: '#091836',
                            950: '#040d1e',
                        },
                        cyber: {
                            400: '#22d3ee',
                            500: '#06b6d4',
                            600: '#0891b2',
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    {{-- DataTables --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">

    {{-- Alpine.js --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        * { font-family: 'Inter', sans-serif; }
        
        /* Sidebar */
        .sidebar { 
            background: linear-gradient(180deg, #091836 0%, #0f2447 50%, #163055 100%);
            min-height: 100vh;
            width: 260px;
            position: fixed;
            left: 0; top: 0; bottom: 0;
            overflow-y: auto;
            z-index: 1000;
            transition: transform 0.3s ease;
        }
        .sidebar::-webkit-scrollbar { width: 4px; }
        .sidebar::-webkit-scrollbar-track { background: transparent; }
        .sidebar::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.15); border-radius: 2px; }

        /* Main content */
        .main-content { margin-left: 260px; min-height: 100vh; background: #f0f4f8; }
        
        /* Sidebar nav links */
        .nav-link-sidebar {
            display: flex; align-items: center; gap: 10px;
            padding: 10px 20px; color: rgba(255,255,255,0.7);
            border-radius: 8px; margin: 2px 12px;
            font-size: 0.875rem; font-weight: 500;
            transition: all 0.2s ease;
            text-decoration: none;
        }
        .nav-link-sidebar:hover {
            background: rgba(255,255,255,0.1);
            color: white;
        }
        .nav-link-sidebar.active {
            background: rgba(99, 102, 241, 0.3);
            color: white;
            border-left: 3px solid #22d3ee;
        }
        .nav-link-sidebar i { font-size: 1.1rem; width: 20px; }

        /* Sidebar section label */
        .sidebar-section {
            font-size: 0.65rem; font-weight: 700; letter-spacing: 0.12em;
            color: rgba(255,255,255,0.35); padding: 16px 20px 6px;
            text-transform: uppercase;
        }

        /* Top navbar */
        .top-navbar {
            background: white;
            border-bottom: 1px solid #e2e8f0;
            padding: 0 24px;
            height: 64px;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 100;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06);
        }

        /* Cards */
        .stat-card {
            background: white; border-radius: 12px;
            padding: 20px 24px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06), 0 1px 2px rgba(0,0,0,0.04);
            border: 1px solid rgba(226, 232, 240, 0.8);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .stat-card:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0,0,0,0.1); }

        /* Content card */
        .content-card {
            background: white; border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06);
            border: 1px solid rgba(226, 232, 240, 0.8);
        }

        /* Badge styles */
        .badge-status-active { @apply bg-green-100 text-green-700; }
        .badge-status-expired { @apply bg-red-100 text-red-700; }
        .badge-status-expiring_soon { @apply bg-yellow-100 text-yellow-700; }

        /* Flash messages */
        .flash-message { animation: slideDown 0.3s ease; }
        @keyframes slideDown { from { transform: translateY(-20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }

        /* Btn spinner */
        .btn-loading .spinner { display: inline-block !important; }
        .spinner { display: none; }

        /* Priority badges */
        .priority-low { background: #dcfce7; color: #166534; }
        .priority-medium { background: #dbeafe; color: #1e40af; }
        .priority-high { background: #fed7aa; color: #9a3412; }
        .priority-critical { background: #fecaca; color: #991b1b; }

        /* Status badges */
        .status-open { background: #dbeafe; color: #1e40af; }
        .status-in_progress { background: #fef9c3; color: #713f12; }
        .status-resolved { background: #dcfce7; color: #166534; }
        .status-closed { background: #f3f4f6; color: #374151; }

        /* Timeline */
        .timeline-line::before {
            content: ''; position: absolute; left: 19px; top: 0; bottom: 0;
            width: 2px; background: #e2e8f0;
        }

        /* Mobile */
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .main-content { margin-left: 0; }
        }

        /* DataTables override */
        .dataTables_wrapper .dataTables_filter input {
            border: 1px solid #e2e8f0; border-radius: 8px;
            padding: 6px 12px; outline: none;
        }
        .dataTables_wrapper .dataTables_filter input:focus { border-color: #6366f1; }
        table.dataTable thead th { background: #f8fafc; font-weight: 600; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.05em; color: #64748b; }

        /* Smooth animations */
        .fade-in { animation: fadeIn 0.4s ease; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body class="h-full bg-gray-50">

    {{-- ════════════════════════════════════════════ --}}
    {{-- SIDEBAR --}}
    {{-- ════════════════════════════════════════════ --}}
    <aside class="sidebar" id="sidebar">
        {{-- Logo / Brand --}}
        <div class="px-5 py-5 border-b border-white/10">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-lg bg-cyan-400 flex items-center justify-center">
                    <i class="bi bi-shield-fill-check text-navy-900 text-lg"></i>
                </div>
                <div>
                    <div class="text-white font-bold text-sm leading-tight">GCSG</div>
                    <div class="text-white/40 text-xs">Cyber Security Group</div>
                </div>
            </div>
        </div>

        {{-- User info --}}
        <div class="px-5 py-4 border-b border-white/10">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-full bg-gradient-to-br from-indigo-400 to-cyan-400 flex items-center justify-center text-white font-bold text-sm">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <div class="text-white font-medium text-sm truncate">{{ auth()->user()->name }}</div>
                    <div class="text-white/40 text-xs capitalize">{{ auth()->user()->getRoleNames()->first() }}</div>
                </div>
            </div>
        </div>

        {{-- Nav --}}
        <nav class="py-4">
            <div class="sidebar-section">Main</div>
            <a href="{{ route('dashboard') }}" class="nav-link-sidebar {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2-fill"></i> Dashboard
            </a>

            @can('view clients')
            <div class="sidebar-section">CRM</div>
            <a href="{{ route('clients.index') }}" class="nav-link-sidebar {{ request()->routeIs('clients.*') ? 'active' : '' }}">
                <i class="bi bi-people-fill"></i> Clients
            </a>
            @endcan

            @can('view products')
            <a href="{{ route('products.index') }}" class="nav-link-sidebar {{ request()->routeIs('products.*') ? 'active' : '' }}">
                <i class="bi bi-box-seam-fill"></i> Products
            </a>
            @endcan

            @can('view licences')
            <a href="{{ route('licences.index') }}" class="nav-link-sidebar {{ request()->routeIs('licences.*') ? 'active' : '' }}">
                <i class="bi bi-key-fill"></i> Licences
            </a>
            @endcan

            @can('view tickets')
            <div class="sidebar-section">Support</div>
            <a href="{{ route('tickets.index') }}" class="nav-link-sidebar {{ request()->routeIs('tickets.*') ? 'active' : '' }}">
                <i class="bi bi-ticket-fill"></i> Tickets
                @php
                    $openCount = \App\Models\Ticket::whereIn('status', ['open'])->count();
                @endphp
                @if($openCount > 0)
                    <span class="ml-auto bg-red-500 text-white text-xs rounded-full px-2 py-0.5">{{ $openCount }}</span>
                @endif
            </a>
            @endcan

            @can('view reports')
            <div class="sidebar-section">Analytics</div>
            <a href="{{ route('reports.index') }}" class="nav-link-sidebar {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                <i class="bi bi-bar-chart-fill"></i> Reports
            </a>
            @endcan

            @can('view users')
            <div class="sidebar-section">Administration</div>
            <a href="{{ route('users.index') }}" class="nav-link-sidebar {{ request()->routeIs('users.*') ? 'active' : '' }}">
                <i class="bi bi-person-badge-fill"></i> Users
            </a>
            @endcan

            <div class="sidebar-section">Account</div>
            <a href="{{ route('notifications.index') }}" class="nav-link-sidebar {{ request()->routeIs('notifications.*') ? 'active' : '' }}">
                <i class="bi bi-bell-fill"></i> Notifications
                @php $unread = auth()->user()->unreadNotifications()->count(); @endphp
                @if($unread > 0)
                    <span class="ml-auto bg-cyan-400 text-navy-900 text-xs rounded-full px-2 py-0.5 font-bold">{{ $unread }}</span>
                @endif
            </a>

            {{-- Logout --}}
            <form method="POST" action="{{ route('logout') }}" class="mx-3 mt-4">
                @csrf
                <button type="submit" class="w-full flex items-center gap-2 px-4 py-2.5 rounded-lg text-red-400 hover:bg-red-500/10 transition-colors text-sm font-medium">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            </form>
        </nav>
    </aside>

    {{-- ════════════════════════════════════════════ --}}
    {{-- MAIN CONTENT --}}
    {{-- ════════════════════════════════════════════ --}}
    <div class="main-content">

        {{-- TOP NAVBAR --}}
        <div class="top-navbar">
            <div class="flex items-center gap-4">
                {{-- Mobile menu toggle --}}
                <button onclick="document.getElementById('sidebar').classList.toggle('open')"
                        class="md:hidden p-2 rounded-lg hover:bg-gray-100 text-gray-500">
                    <i class="bi bi-list text-xl"></i>
                </button>

                {{-- Page title / breadcrumb --}}
                <div>
                    <h1 class="text-gray-800 font-semibold text-base">@yield('page-title', 'Dashboard')</h1>
                    <div class="text-gray-400 text-xs">@yield('breadcrumb', 'Home / Dashboard')</div>
                </div>
            </div>

            <div class="flex items-center gap-3">
                {{-- Notification bell --}}
                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open"
                            class="relative p-2 rounded-lg hover:bg-gray-100 text-gray-600 transition-colors">
                        <i class="bi bi-bell text-lg"></i>
                        @if($unread > 0)
                            <span class="absolute -top-0.5 -right-0.5 w-4 h-4 bg-red-500 rounded-full text-white text-xs flex items-center justify-center font-bold">
                                {{ $unread > 9 ? '9+' : $unread }}
                            </span>
                        @endif
                    </button>

                    <div x-show="open" @click.outside="open = false"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100"
                         class="absolute right-0 mt-2 w-80 bg-white rounded-xl shadow-xl border border-gray-100 z-50"
                         style="display:none;">
                        <div class="p-4 border-b flex items-center justify-between">
                            <span class="font-semibold text-gray-800">Notifications</span>
                            @if($unread > 0)
                            <form action="{{ route('notifications.read-all') }}" method="POST">
                                @csrf
                                <button class="text-xs text-indigo-600 hover:text-indigo-800">Mark all read</button>
                            </form>
                            @endif
                        </div>
                        <div class="max-h-64 overflow-y-auto">
                            @forelse(auth()->user()->notifications()->latest()->take(8)->get() as $notif)
                            <a href="{{ $notif->url ?? '#' }}"
                               class="flex items-start gap-3 px-4 py-3 hover:bg-gray-50 {{ $notif->isRead() ? 'opacity-60' : '' }}">
                                <span class="w-2 h-2 rounded-full mt-1.5 flex-shrink-0 {{ $notif->isRead() ? 'bg-gray-300' : 'bg-indigo-500' }}"></span>
                                <div class="flex-1 min-w-0">
                                    <div class="text-sm font-medium text-gray-800">{{ $notif->title }}</div>
                                    <div class="text-xs text-gray-500 truncate">{{ $notif->message }}</div>
                                    <div class="text-xs text-gray-400 mt-0.5">{{ $notif->created_at->diffForHumans() }}</div>
                                </div>
                            </a>
                            @empty
                            <div class="p-6 text-center text-gray-400 text-sm">No notifications yet</div>
                            @endforelse
                        </div>
                        <div class="p-3 border-t">
                            <a href="{{ route('notifications.index') }}" class="block text-center text-xs text-indigo-600 hover:text-indigo-800 font-medium">View all notifications</a>
                        </div>
                    </div>
                </div>

                {{-- User avatar --}}
                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open" class="flex items-center gap-2 hover:bg-gray-100 rounded-lg px-2 py-1.5 transition-colors">
                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-indigo-500 to-cyan-400 flex items-center justify-center text-white font-bold text-sm">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <span class="text-gray-700 text-sm font-medium hidden sm:block">{{ auth()->user()->name }}</span>
                        <i class="bi bi-chevron-down text-gray-400 text-xs"></i>
                    </button>

                    <div x-show="open" @click.outside="open = false"
                         x-transition class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-xl border border-gray-100 z-50 py-1" style="display:none;">
                        <div class="px-4 py-2 border-b">
                            <div class="text-sm font-semibold text-gray-800">{{ auth()->user()->name }}</div>
                            <div class="text-xs text-gray-500 capitalize">{{ auth()->user()->getRoleNames()->first() }}</div>
                        </div>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 flex items-center gap-2">
                                <i class="bi bi-box-arrow-right"></i> Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        {{-- PAGE CONTENT --}}
        <main class="p-6 fade-in">
            {{-- Flash Messages --}}
            @if(session('success'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
                 class="flash-message mb-4 flex items-center gap-3 bg-green-50 border border-green-200 text-green-800 rounded-xl px-4 py-3">
                <i class="bi bi-check-circle-fill text-green-500 text-lg"></i>
                <span class="flex-1 text-sm font-medium">{{ session('success') }}</span>
                <button @click="show = false" class="text-green-400 hover:text-green-600"><i class="bi bi-x-lg text-xs"></i></button>
            </div>
            @endif

            @if(session('error'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
                 class="flash-message mb-4 flex items-center gap-3 bg-red-50 border border-red-200 text-red-800 rounded-xl px-4 py-3">
                <i class="bi bi-exclamation-circle-fill text-red-500 text-lg"></i>
                <span class="flex-1 text-sm font-medium">{{ session('error') }}</span>
                <button @click="show = false" class="text-red-400 hover:text-red-600"><i class="bi bi-x-lg text-xs"></i></button>
            </div>
            @endif

            @if(isset($errors) && $errors->any())
            <div class="flash-message mb-4 bg-red-50 border border-red-200 text-red-800 rounded-xl px-4 py-3">
                <div class="flex items-center gap-2 mb-1">
                    <i class="bi bi-exclamation-triangle-fill text-red-500"></i>
                    <span class="font-semibold text-sm">Please fix the following errors:</span>
                </div>
                <ul class="list-disc list-inside text-sm space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            @yield('content')
        </main>
    </div>

    {{-- jQuery --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    {{-- Bootstrap 5 JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    {{-- DataTables --}}
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
    {{-- Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        // Loading spinner on form submit
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', function() {
                const btn = this.querySelector('[data-loading]');
                if (btn) {
                    btn.disabled = true;
                    btn.classList.add('btn-loading');
                    btn.querySelector('.btn-text')?.classList.add('hidden');
                    btn.querySelector('.btn-spinner')?.classList.remove('hidden');
                }
            });
        });

        // Init all DataTables
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof $ !== 'undefined' && $.fn.DataTable) {
                $('.datatable').DataTable({
                    responsive: true,
                    pageLength: 15,
                    language: {
                        search: '',
                        searchPlaceholder: 'Search...',
                    }
                });
            }
        });
    </script>

    @stack('scripts')
</body>
</html>
