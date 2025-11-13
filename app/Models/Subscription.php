<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class Subscription extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'plan_id',
        'status',
        'start_date',
        'end_date',
        'next_billing_date',
        'trial_ends_at',
        'cancelled_at',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'datetime',
            'end_date' => 'datetime',
            'next_billing_date' => 'datetime',
            'trial_ends_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function isOnTrial(): bool
    {
        return $this->status === 'trialing' && $this->trial_ends_at && $this->trial_ends_at->isFuture();
    }

    public function isPastDue(): bool
    {
        return $this->status === 'past_due';
    }

    public function isSuspended(): bool
    {
        return $this->status === 'suspended';
    }

    public function calculateNextBillingDate(): ?Carbon
    {
        if ($this->plan->isFree()) {
            return null;
        }

        if (!$this->next_billing_date) {
            return $this->start_date->addMonth();
        }

        return $this->next_billing_date->addMonth();
    }

    public function incrementBillingDate(): void
    {
        if (!$this->plan->isFree()) {
            $this->update([
                'next_billing_date' => $this->calculateNextBillingDate(),
            ]);
        }
    }

    public function shouldGenerateInvoice(): bool
    {
        if ($this->plan->isFree() || !$this->next_billing_date) {
            return false;
        }

        // Generate invoice 7 days before billing date
        return now()->gte($this->next_billing_date->subDays(7)) &&
               !$this->invoices()->where('status', 'pending')->where('due_date', $this->next_billing_date)->exists();
    }

    public function isOverdue(): bool
    {
        if ($this->plan->isFree()) {
            return false;
        }

        return $this->next_billing_date && $this->next_billing_date->isPast() &&
               !$this->invoices()->where('status', 'paid')->where('due_date', $this->next_billing_date)->exists();
    }
}
