<?php

namespace App\Exports;

use App\Models\Ticket;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class TicketsExport implements FromCollection, WithHeadings, WithMapping
{
    public function __construct(private string $from, private string $to) {}

    public function collection()
    {
        return Ticket::with(['client', 'creator', 'assignee'])
                      ->whereBetween('created_at', [$this->from, $this->to . ' 23:59:59'])
                      ->get();
    }

    public function headings(): array
    {
        return ['#', 'Ticket Number', 'Subject', 'Client', 'Priority', 'Status', 'Category', 'Created By', 'Assigned To', 'Created At', 'Resolved At'];
    }

    public function map($ticket): array
    {
        return [
            $ticket->id,
            $ticket->ticket_number,
            $ticket->subject,
            $ticket->client->name ?? '-',
            $ticket->priority,
            $ticket->status,
            $ticket->category,
            $ticket->creator->name ?? '-',
            $ticket->assignee->name ?? '-',
            $ticket->created_at->format('Y-m-d H:i'),
            $ticket->resolved_at?->format('Y-m-d H:i') ?? '-',
        ];
    }
}
