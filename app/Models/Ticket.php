<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ticket extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'ticket_number',
        'client_id',
        'created_by',
        'assigned_to',
        'licence_id',
        'subject',
        'description',
        'priority',
        'status',
        'category',
        'resolved_at',
        'overdue_alert_sent',
    ];

    protected $casts = [
        'resolved_at'        => 'datetime',
        'overdue_alert_sent' => 'boolean',
    ];

    const PRIORITIES = [
        'low'      => 'Low',
        'medium'   => 'Medium',
        'high'     => 'High',
        'critical' => 'Critical',
    ];

    const STATUSES = [
        'open'        => 'Open',
        'in_progress' => 'In Progress',
        'resolved'    => 'Resolved',
        'closed'      => 'Closed',
    ];

    const CATEGORIES = [
        'technical' => 'Technical',
        'billing'   => 'Billing',
        'licence'   => 'Licence',
        'general'   => 'General',
    ];

    // Auto-generate ticket number
    protected static function boot()
    {
        parent::boot();
        static::creating(function ($ticket) {
            $ticket->ticket_number = 'TKT-' . strtoupper(uniqid());
        });
    }

    // Relationships
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function licence(): BelongsTo
    {
        return $this->belongsTo(Licence::class);
    }

    public function notes(): HasMany
    {
        return $this->hasMany(TicketNote::class)->orderBy('created_at');
    }

    // Scopes
    public function scopeOpen($query)
    {
        return $query->where('status', 'open');
    }

    public function scopeInProgress($query)
    {
        return $query->where('status', 'in_progress');
    }

    public function scopeResolved($query)
    {
        return $query->where('status', 'resolved');
    }

    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    public function scopeByPriority($query, string $priority)
    {
        return $query->where('priority', $priority);
    }

    public function scopeAssignedTo($query, int $userId)
    {
        return $query->where('assigned_to', $userId);
    }

    public function scopeCreatedBy($query, int $userId)
    {
        return $query->where('created_by', $userId);
    }

    public function scopeOverdue($query)
    {
        return $query->whereIn('status', ['open', 'in_progress'])
                     ->where('created_at', '<', now()->subHours(48));
    }

    // Helpers
    public function isOverdue(): bool
    {
        return in_array($this->status, ['open', 'in_progress'])
            && $this->created_at->lt(now()->subHours(48));
    }

    public function getPriorityColor(): string
    {
        return match($this->priority) {
            'low'      => 'green',
            'medium'   => 'blue',
            'high'     => 'orange',
            'critical' => 'red',
            default    => 'gray',
        };
    }

    public function getStatusColor(): string
    {
        return match($this->status) {
            'open'        => 'blue',
            'in_progress' => 'yellow',
            'resolved'    => 'green',
            'closed'      => 'gray',
            default       => 'gray',
        };
    }
}
