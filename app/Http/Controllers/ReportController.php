<?php

namespace App\Http\Controllers;

use App\Models\Licence;
use App\Models\Ticket;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\TicketsExport;
use App\Exports\LicencesExport;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $from = $request->from ?? now()->startOfMonth()->toDateString();
        $to   = $request->to   ?? now()->toDateString();

        // Tickets stats
        $ticketsByStatus = Ticket::selectRaw('status, count(*) as count')
                                  ->whereBetween('created_at', [$from, $to . ' 23:59:59'])
                                  ->groupBy('status')
                                  ->pluck('count', 'status');

        $ticketsByPriority = Ticket::selectRaw('priority, count(*) as count')
                                    ->whereBetween('created_at', [$from, $to . ' 23:59:59'])
                                    ->groupBy('priority')
                                    ->pluck('count', 'priority');

        $ticketsByAgent = User::role('support_agent')
                              ->withCount(['createdTickets as total_tickets' => fn($q) => $q->whereBetween('created_at', [$from, $to . ' 23:59:59'])])
                              ->get();

        // Licences stats
        $licencesByStatus = Licence::selectRaw('status, count(*) as count')
                                    ->groupBy('status')
                                    ->pluck('count', 'status');

        $expiringThisMonth = Licence::with(['client', 'product'])
                                     ->whereMonth('expiry_date', now()->month)
                                     ->whereYear('expiry_date', now()->year)
                                     ->get();

        return view('reports.index', compact(
            'from', 'to',
            'ticketsByStatus', 'ticketsByPriority', 'ticketsByAgent',
            'licencesByStatus', 'expiringThisMonth'
        ));
    }

    public function exportTicketsPdf(Request $request)
    {
        $from = $request->from ?? now()->startOfMonth()->toDateString();
        $to   = $request->to   ?? now()->toDateString();

        $tickets = Ticket::with(['client', 'creator', 'assignee'])
                          ->whereBetween('created_at', [$from, $to . ' 23:59:59'])
                          ->get();

        $pdf = Pdf::loadView('reports.tickets-pdf', compact('tickets', 'from', 'to'))
                   ->setPaper('a4', 'landscape');

        return $pdf->download("tickets-report-{$from}-{$to}.pdf");
    }

    public function exportLicencesPdf(Request $request)
    {
        $status   = $request->status ?? null;
        $licences = Licence::with(['client', 'product'])
                            ->when($status, fn($q) => $q->where('status', $status))
                            ->get();

        $pdf = Pdf::loadView('reports.licences-pdf', compact('licences', 'status'))
                   ->setPaper('a4', 'landscape');

        return $pdf->download("licences-report.pdf");
    }

    public function exportTicketsExcel(Request $request)
    {
        $from = $request->from ?? now()->startOfMonth()->toDateString();
        $to   = $request->to   ?? now()->toDateString();

        return Excel::download(new TicketsExport($from, $to), "tickets-{$from}-{$to}.xlsx");
    }

    public function exportLicencesExcel()
    {
        return Excel::download(new LicencesExport(), 'licences.xlsx');
    }
}
