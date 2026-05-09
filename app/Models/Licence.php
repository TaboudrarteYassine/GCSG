<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Licence extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'client_id',
        'product_id',
        'licence_key',
        'purchase_date',
        'expiry_date',
        'status',
        'seats',
        'notes',
        'alert_sent',
    ];

    protected $casts = [
        'purchase_date' => 'date',
        'expiry_date'   => 'date',
        'alert_sent'    => 'boolean',
    ];

    const STATUSES = [
        'active'        => 'Active',
        'expired'       => 'Expired',
        'expiring_soon' => 'Expiring Soon',
        'suspended'     => 'Suspended',
    ];

    // Relationships
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeExpired($query)
    {
        return $query->where('status', 'expired');
    }

    public function scopeExpiringSoon($query)
    {
        return $query->where('status', 'expiring_soon');
    }

    public function scopeExpiring30Days($query)
    {
        return $query->where('expiry_date', '<=', Carbon::now()->addDays(30))
                     ->where('expiry_date', '>=', Carbon::now())
                     ->where('status', '!=', 'expired');
    }

    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    // Auto-compute status
    public function computeStatus(): string
    {
        if ($this->expiry_date->isPast()) {
            return 'expired';
        }
        if ($this->expiry_date->diffInDays(now()) <= 30) {
            return 'expiring_soon';
        }
        return $this->status === 'suspended' ? 'suspended' : 'active';
    }

    public function getDaysUntilExpiry(): int
    {
        return (int) now()->diffInDays($this->expiry_date, false);
    }

    public function getStatusBadgeColor(): string
    {
        return match($this->status) {
            'active'        => 'green',
            'expired'       => 'red',
            'expiring_soon' => 'yellow',
            'suspended'     => 'gray',
            default         => 'blue',
        };
    }
}
