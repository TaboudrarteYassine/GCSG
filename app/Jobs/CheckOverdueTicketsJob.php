<?php

namespace App\Jobs;

use App\Mail\OverdueTicketMail;
use App\Models\AppNotification;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class CheckOverdueTicketsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(): void
    {
        $tickets = Ticket::with(['client', 'creator', 'assignee'])
                          ->whereIn('status', ['open', 'in_progress'])
                          ->where('created_at', '<', now()->subHours(48))
                          ->where('overdue_alert_sent', false)
                          ->get();

        foreach ($tickets as $ticket) {
            $admins = User::role('admin')->get();
            foreach ($admins as $admin) {
                Mail::to($admin->email)->queue(new OverdueTicketMail($ticket));

                AppNotification::create([
                    'user_id' => $admin->id,
                    'title'   => 'Overdue Ticket Alert',
                    'message' => "Ticket #{$ticket->ticket_number} has been open for more than 48 hours.",
                    'type'    => 'danger',
                    'url'     => route('tickets.show', $ticket),
                ]);
            }

            // Also notify agent
            if ($ticket->creator) {
                AppNotification::create([
                    'user_id' => $ticket->created_by,
                    'title'   => 'Your Ticket is Overdue',
                    'message' => "Ticket #{$ticket->ticket_number} has been open for more than 48 hours.",
                    'type'    => 'warning',
                    'url'     => route('tickets.show', $ticket),
                ]);
            }

            $ticket->update(['overdue_alert_sent' => true]);
        }
    }
}
