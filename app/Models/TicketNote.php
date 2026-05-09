<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TicketNote extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_id',
        'user_id',
        'note',
        'type',
        'old_status',
        'new_status',
        'is_internal',
    ];

    protected $casts = [
        'is_internal' => 'boolean',
    ];

    const TYPES = [
        'comment'       => 'Comment',
        'status_change' => 'Status Change',
        'assignment'    => 'Assignment',
        'resolution'    => 'Resolution',
    ];

    // Relationships
    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Helpers
    public function getIcon(): string
    {
        return match($this->type) {
            'status_change' => 'arrow-right-circle',
            'assignment'    => 'user-check',
            'resolution'    => 'check-circle',
            default         => 'message-circle',
        };
    }

    public function getIconColor(): string
    {
        return match($this->type) {
            'status_change' => 'text-yellow-500',
            'assignment'    => 'text-blue-500',
            'resolution'    => 'text-green-500',
            default         => 'text-gray-500',
        };
    }
}
