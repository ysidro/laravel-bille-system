<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InvoiceItem extends Model
{
    protected $fillable = [
        'invoice_id',
        'description',
        'quantity',
        'unit_price',
        'subtotal',
        'sort_order',
    ];

    protected $casts = [
        'quantity'   => 'decimal:2',
        'unit_price' => 'decimal:2',
        'subtotal'   => 'decimal:2',
    ];

    protected static function boot(): void
    {
        parent::boot();

        static::saving(function (InvoiceItem $item) {
            $item->subtotal = round($item->quantity * $item->unit_price, 2);
        });

        static::saved(function (InvoiceItem $item) {
            $item->invoice->recalculate();
        });

        static::deleted(function (InvoiceItem $item) {
            $item->invoice->recalculate();
        });
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }
}
