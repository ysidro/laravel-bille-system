<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Expense extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'project_id',
        'name',
        'description',
        'category',
        'amount',
        'currency',
        'billing_cycle',
        'billing_date',
        'next_billing_date',
        'is_active',
        'provider',
        'notes',
    ];

    protected $casts = [
        'amount'            => 'decimal:2',
        'billing_date'      => 'date',
        'next_billing_date' => 'date',
        'is_active'         => 'boolean',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function getAnnualCostAttribute(): float
    {
        return match ($this->billing_cycle) {
            'monthly'   => $this->amount * 12,
            'quarterly' => $this->amount * 4,
            'yearly'    => $this->amount,
            default     => $this->amount,
        };
    }
}
