<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use App\Models\Client;
use App\Models\Licence;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->hasRole('admin')) {
            return $this->adminDashboard();
        } elseif ($user->hasRole('support_agent')) {
            return $this->agentDashboard($user);
        } elseif ($user->hasRole('technicien')) {
            return $this->techDashboard($user);
        }

        return view('dashboard.index', ['data' => []]);
    }

    private function adminDashboard()
    {
        $data = [
            'total_clients'      => Client::count(),
            'total_licences'     => Licence::count(),
            'active_licences'    => Licence::where('status', 'active')->count(),
            'expiring_licences'  => Licence::where('status', 'expiring_soon')->count(),
            'expired_licences'   => Licence::where('status', 'expired')->count(),
            'total_tickets'      => Ticket::count(),
            'open_tickets'       => Ticket::where('status', 'open')->count(),
            'in_progress'        => Ticket::where('status', 'in_progress')->count(),
            'resolved_tickets'   => Ticket::where('status', 'resolved')->count(),
            'total_users'        => User::count(),
            // Chart data - tickets per status
            'tickets_by_status'  => Ticket::selectRaw('status, count(*) as count')
                                         ->groupBy('status')
                                         ->pluck('count', 'status'),
            // Chart data - tickets per priority
            'tickets_by_priority' => Ticket::selectRaw('priority, count(*) as count')
                                          ->groupBy('priority')
                                          ->pluck('count', 'priority'),
            // Last 7 days tickets
            'tickets_last_7_days' => Ticket::selectRaw('DATE(created_at) as date, count(*) as count')
                                          ->where('created_at', '>=', now()->subDays(7))
                                          ->groupBy('date')
                                          ->orderBy('date')
                                          ->get(),
            // Recent tickets
            'recent_tickets'     => Ticket::with(['client', 'assignee'])
                                         ->latest()
                                         ->take(5)
                                         ->get(),
            // Expiring licences
            'expiring_soon'      => Licence::with(['client', 'product'])
                                          ->where('status', 'expiring_soon')
                                          ->take(5)
                                          ->get(),
            // Team performance
            'team_performance'   => User::role('technicien')
                                       ->withCount(['assignedTickets as total' => fn($q) => $q,
                                                    'assignedTickets as resolved' => fn($q) => $q->where('status', 'resolved')])
                                       ->get(),
        ];

        return view('dashboard.index', compact('data'));
    }

    private function agentDashboard(User $user)
    {
        $data = [
            'my_tickets'         => Ticket::where('created_by', $user->id)->count(),
            'my_open'            => Ticket::where('created_by', $user->id)->where('status', 'open')->count(),
            'my_in_progress'     => Ticket::where('created_by', $user->id)->where('status', 'in_progress')->count(),
            'my_resolved'        => Ticket::where('created_by', $user->id)->where('status', 'resolved')->count(),
            'recent_tickets'     => Ticket::with(['client', 'assignee'])
                                         ->where('created_by', $user->id)
                                         ->latest()
                                         ->take(5)
                                         ->get(),
            'tickets_by_status'  => Ticket::where('created_by', $user->id)
                                         ->selectRaw('status, count(*) as count')
                                         ->groupBy('status')
                                         ->pluck('count', 'status'),
        ];

        return view('dashboard.index', compact('data'));
    }

    private function techDashboard(User $user)
    {
        $data = [
            'assigned_tickets'   => Ticket::where('assigned_to', $user->id)->whereNotIn('status', ['resolved', 'closed'])->count(),
            'resolved_today'     => Ticket::where('assigned_to', $user->id)
                                         ->where('status', 'resolved')
                                         ->whereDate('resolved_at', today())
                                         ->count(),
            'total_resolved'     => Ticket::where('assigned_to', $user->id)->where('status', 'resolved')->count(),
            'overdue'            => Ticket::where('assigned_to', $user->id)
                                         ->whereIn('status', ['open', 'in_progress'])
                                         ->where('created_at', '<', now()->subHours(48))
                                         ->count(),
            'recent_tickets'     => Ticket::with(['client', 'creator'])
                                         ->where('assigned_to', $user->id)
                                         ->whereNotIn('status', ['closed'])
                                         ->latest()
                                         ->take(5)
                                         ->get(),
            'tickets_by_status'  => Ticket::where('assigned_to', $user->id)
                                         ->selectRaw('status, count(*) as count')
                                         ->groupBy('status')
                                         ->pluck('count', 'status'),
        ];

        return view('dashboard.index', compact('data'));
    }
}
