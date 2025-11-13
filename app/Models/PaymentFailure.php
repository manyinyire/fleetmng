<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentFailure extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'invoice_id',
        'payment_id',
        'transaction_id',
        'amount',
        'error_message',
        'error_code',
        'gateway_response',
        'failed_at',
        'notified',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'failed_at' => 'datetime',
            'notified' => 'boolean',
            'gateway_response' => 'array',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class);
    }
}
