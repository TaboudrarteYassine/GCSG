<?php

namespace App\Services;

use App\Models\AppNotification;
use App\Models\Ticket;
use App\Models\TicketNote;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Pagination\LengthAwarePaginator;

class TicketService
{
    public function createTicket(array $data): Ticket
    {
        $data['created_by'] = Auth::id();
        $ticket = Ticket::create($data);

        // Notify assigned technician
        if (!empty($data['assigned_to'])) {
            $this->notifyAssignment($ticket);
        }

        // Add creation note
        TicketNote::create([
            'ticket_id' => $ticket->id,
            'user_id'   => Auth::id(),
            'note'      => 'Ticket created.',
            'type'      => 'comment',
        ]);

        return $ticket;
    }

    public function updateTicket(Ticket $ticket, array $data): Ticket
    {
        $oldStatus = $ticket->status;
        $oldAssignee = $ticket->assigned_to;

        $ticket->update($data);

        // Log status change
        if (isset($data['status']) && $data['status'] !== $oldStatus) {
            TicketNote::create([
                'ticket_id'  => $ticket->id,
                'user_id'    => Auth::id(),
                'note'       => "Status changed from {$oldStatus} to {$data['status']}.",
                'type'       => 'status_change',
                'old_status' => $oldStatus,
                'new_status' => $data['status'],
            ]);

            if ($data['status'] === 'resolved') {
                $ticket->update(['resolved_at' => now()]);
            }
        }

        // Log assignment change
        if (isset($data['assigned_to']) && $data['assigned_to'] !== $oldAssignee) {
            $this->notifyAssignment($ticket);
            TicketNote::create([
                'ticket_id' => $ticket->id,
                'user_id'   => Auth::id(),
                'note'      => 'Ticket reassigned.',
                'type'      => 'assignment',
            ]);
        }

        return $ticket->fresh();
    }

    public function addNote(Ticket $ticket, array $data): TicketNote
    {
        return TicketNote::create([
            'ticket_id'   => $ticket->id,
            'user_id'     => Auth::id(),
            'note'        => $data['note'],
            'type'        => $data['type'] ?? 'comment',
            'is_internal' => $data['is_internal'] ?? false,
        ]);
    }

    public function deleteTicket(Ticket $ticket): void
    {
        $ticket->delete();
    }

    public function getPaginatedTickets(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $user  = Auth::user();
        $query = Ticket::with(['client', 'creator', 'assignee']);

        // Role-based filtering
        if ($user->hasRole('technicien')) {
            $query->where('assigned_to', $user->id);
        } elseif ($user->hasRole('support_agent')) {
            // agents see all tickets they created or all open tickets
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['priority'])) {
            $query->where('priority', $filters['priority']);
        }

        if (!empty($filters['assigned_to'])) {
            $query->where('assigned_to', $filters['assigned_to']);
        }

        if (!empty($filters['created_by'])) {
            $query->where('created_by', $filters['created_by']);
        }

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('subject', 'like', "%{$search}%")
                  ->orWhere('ticket_number', 'like', "%{$search}%")
                  ->orWhereHas('client', fn($c) => $c->where('name', 'like', "%{$search}%"));
            });
        }

        return $query->latest()->paginate($perPage);
    }

    private function notifyAssignment(Ticket $ticket): void
    {
        if ($ticket->assigned_to) {
            AppNotification::create([
                'user_id' => $ticket->assigned_to,
                'title'   => 'New Ticket Assigned',
                'message' => "Ticket #{$ticket->ticket_number} has been assigned to you.",
                'type'    => 'info',
                'url'     => route('tickets.show', $ticket),
            ]);
        }
    }
}
