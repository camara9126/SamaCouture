<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;


class SubscriptionRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'subscription_id', 'amount', 'method', 'reference', 'proof_path',
        'status', 'grace_ends_at', 'admin_note', 'reviewed_at', 'reviewed_by', 
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'reviewed_at' => 'datetime',
            'grace_ends_at' => 'datetime',
        ];
    }

    public function isInGracePeriod(): bool
    {
        return $this->status === 'pending'
            && $this->grace_ends_at
            && $this->grace_ends_at->isFuture();
    }

    public function subscription(): BelongsTo
    {
        return $this->belongsTo(Subscription::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}