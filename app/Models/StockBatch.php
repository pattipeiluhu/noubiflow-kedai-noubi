<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockBatch extends Model
{
    protected $fillable = [
        'batch_code',
        'raw_material_id',
        'purchase_id',
        'received_date',
        'expired_date',
        'initial_qty',
        'remaining_qty',
        'unit_cost',
    ];

    protected $casts = [
        'received_date' => 'date',
        'expired_date' => 'date',
        'initial_qty' => 'decimal:2',
        'remaining_qty' => 'decimal:2',
        'unit_cost' => 'decimal:2',
    ];

    public function rawMaterial(): BelongsTo
    {
        return $this->belongsTo(RawMaterial::class);
    }

    public function purchase(): BelongsTo
    {
        return $this->belongsTo(Purchase::class);
    }

    public function scopeFifoOrder($query)
    {
        return $query->orderBy('received_date', 'asc')
            ->orderBy('id', 'asc');
    }
}