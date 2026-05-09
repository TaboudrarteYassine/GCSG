<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTicketRequest;
use App\Http\Requests\UpdateTicketRequest;
use App\Http\Requests\StoreTicketNoteRequest;
use App\Models\Client;
use App\Models\Licence;
use App\Models\Ticket;
use App\Models\User;
use App\Services\TicketService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TicketController extends Controller
{
    public function __construct(private TicketService $ticketService) {}

    public function index(Request $request)
    {
        $filters    = $request->only(['search', 'status', 'priority', 'assigned_to', 'created_by']);
        $tickets    = $this->ticketService->getPaginatedTickets($filters);
        $statuses   = Ticket::STATUSES;
        $priorities = Ticket::PRIORITIES;
        $agents     = User::role('support_agent')->get(['id', 'name']);
        $techs      = User::role('technicien')->get(['id', 'name']);

        return view('tickets.index', compact('tickets', 'statuses', 'priorities', 'agents', 'techs', 'filters'));
    }

    public function create()
    {
        $clients    = Client::orderBy('name')->get();
        $techs      = User::role('technicien')->get(['id', 'name']);
        $priorities = Ticket::PRIORITIES;
        $categories = Ticket::CATEGORIES;
        $statuses   = Ticket::STATUSES;

        return view('tickets.create', compact('clients', 'techs', 'priorities', 'categories', 'statuses'));
    }

    public function store(StoreTicketRequest $request)
    {
        $ticket = $this->ticketService->createTicket($request->validated());
        return redirect()->route('tickets.show', $ticket)
                         ->with('success', 'Ticket created successfully!');
    }

    public function show(Ticket $ticket)
    {
        $ticket->load(['client', 'creator', 'assignee', 'licence.product', 'notes.user']);
        $techs = User::role('technicien')->get(['id', 'name']);
        $statuses = Ticket::STATUSES;

        return view('tickets.show', compact('ticket', 'techs', 'statuses'));
    }

    public function edit(Ticket $ticket)
    {
        $clients    = Client::orderBy('name')->get();
        $techs      = User::role('technicien')->get(['id', 'name']);
        $priorities = Ticket::PRIORITIES;
        $categories = Ticket::CATEGORIES;
        $statuses   = Ticket::STATUSES;
        $licences   = Licence::where('client_id', $ticket->client_id)->get();

        return view('tickets.edit', compact('ticket', 'clients', 'techs', 'priorities', 'categories', 'statuses', 'licences'));
    }

    public function update(UpdateTicketRequest $request, Ticket $ticket)
    {
        $this->ticketService->updateTicket($ticket, $request->validated());
        return redirect()->route('tickets.show', $ticket)
                         ->with('success', 'Ticket updated successfully!');
    }

    public function destroy(Ticket $ticket)
    {
        $this->ticketService->deleteTicket($ticket);
        return redirect()->route('tickets.index')
                         ->with('success', 'Ticket deleted successfully!');
    }

    public function addNote(StoreTicketNoteRequest $request, Ticket $ticket)
    {
        $this->ticketService->addNote($ticket, $request->validated());
        return back()->with('success', 'Note added successfully!');
    }

    public function getLicences(Client $client)
    {
        $licences = Licence::where('client_id', $client->id)->with('product')->get();
        return response()->json($licences);
    }
}
