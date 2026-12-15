<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RawMaterial extends Model
{
    protected $fillable = [
        'code',
        'name',
        'unit',
        'safety_stock',
        'reorder_point',
    ];

    protected $casts = [
        'safety_stock' => 'decimal:2',
        'reorder_point' => 'decimal:2',
    ];

    public function batches(): HasMany
    {
        return $this->hasMany(StockBatch::class);
    }

    public function getCurrentStockAttribute(): float
    {
        return (float) $this->batches()->sum('remaining_qty');
    }

    public function getIsLowStockAttribute(): bool
    {
        return $this->current_stock <= (float) $this->reorder_point;
    }

    public function getIsBelowSafetyStockAttribute(): bool
    {
        return $this->current_stock <= (float) $this->safety_stock;
    }
}