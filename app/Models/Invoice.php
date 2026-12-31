<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Invoice extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'invoice_number',
        'client_id',
        'project_id',
        'status',
        'billing_cycle',
        'issue_date',
        'due_date',
        'paid_at',
        'currency',
        'subtotal',
        'tax_rate',
        'tax_amount',
        'discount',
        'apply_retention',
        'retention_amount',
        'total',
        'notes',
        'terms',
        'auto_send',
        'next_send_at',
    ];

    protected $casts = [
        'issue_date'   => 'date',
        'due_date'     => 'date',
        'paid_at'      => 'date',
        'next_send_at' => 'datetime',
        'auto_send'    => 'boolean',
        'subtotal'     => 'decimal:2',
        'tax_rate'     => 'decimal:2',
        'tax_amount'   => 'decimal:2',
        'discount'          => 'decimal:2',
        'apply_retention'   => 'boolean',
        'retention_amount'  => 'decimal:2',
        'total'             => 'decimal:2',
    ];

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (Invoice $invoice) {
            if (empty($invoice->invoice_number)) {
                $invoice->invoice_number = static::generateInvoiceNumber();
            }
        });
    }

    public static function generateInvoiceNumber(): string
    {
        $year   = now()->format('Y');
        $month  = now()->format('m');
        $prefix = sprintf('INV-%s%s-', $year, $month);

        $last = static::withTrashed()
            ->where('invoice_number', 'like', $prefix . '%')
            ->max('invoice_number');

        $next = $last ? (int) substr($last, strlen($prefix)) + 1 : 1;

        return $prefix . sprintf('%04d', $next);
    }

    // ─── Relationships ───────────────────────────────────────────────────────────

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(InvoiceItem::class)->orderBy('sort_order');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    // ─── Business Logic ───────────────────────────────────────────────────────────

    /**
     * Recalculate subtotal, tax and total from invoice items.
     * Call this after saving/updating items.
     */
    public function recalculate(): void
    {
        $subtotal        = $this->items()->sum(\DB::raw('quantity * unit_price'));
        $taxAmount       = round($subtotal * ($this->tax_rate / 100), 2);
        $retentionAmount = $this->apply_retention ? round($subtotal * 0.10, 2) : 0;
        $total           = $subtotal - $this->discount + $taxAmount - $retentionAmount;

        $this->update([
            'subtotal'         => $subtotal,
            'tax_amount'       => $taxAmount,
            'retention_amount' => $retentionAmount,
            'total'            => $total,
        ]);
    }

    public function markAsPaid(): void
    {
        $this->update([
            'status'  => 'paid',
            'paid_at' => now(),
        ]);
    }

    public function isOverdue(): bool
    {
        return $this->status !== 'paid' && $this->due_date->isPast();
    }

    /**
     * Calculate next send date based on billing cycle.
     */
    public function computeNextSendDate(): ?Carbon
    {
        return match ($this->billing_cycle) {
            'monthly'   => now()->addMonth(),
            'quarterly' => now()->addMonths(3),
            'yearly'    => now()->addYear(),
            default     => null,
        };
    }

    public function getAmountPaidAttribute(): float
    {
        return (float) $this->payments()->sum('amount');
    }

    public function getAmountDueAttribute(): float
    {
        return max(0, $this->total - $this->amount_paid);
    }
}
