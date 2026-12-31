<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Client extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'tax_id',
        'tax_type',
        'email',
        'phone',
        'address',
        'city',
        'country',
        'currency',
        'tax_rate',
        'notes',
    ];

    protected $casts = [
        'tax_rate' => 'decimal:2',
    ];

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function getTotalBilledAttribute(): float
    {
        return $this->invoices()->whereIn('status', ['paid'])->sum('total');
    }

    public function getTotalPendingAttribute(): float
    {
        return $this->invoices()->whereIn('status', ['sent', 'overdue'])->sum('total');
    }
}
