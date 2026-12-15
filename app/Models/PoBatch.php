<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PoBatch extends Model
{
    protected $fillable = ['name', 'open_at', 'close_at', 'delivery_date', 'is_active'];
    protected $casts = ['open_at' => 'datetime', 'close_at' => 'datetime', 'delivery_date' => 'date'];

    public function products() { return $this->belongsToMany(Product::class)->withPivot('quota'); }

    public function scopeOpen($q) { return $q->where('is_active', true)->where('open_at', '<=', now())->where('close_at', '>=', now()); }

    public function remaining(Product $p): int
    {
        $sold = OrderItem::where('product_id', $p->id)
            ->whereHas('order', fn ($q) => $q->where('po_batch_id', $this->id)->where('status', '!=', 'dibatalkan'))
            ->sum('qty');
        return max(0, (int) $p->pivot->quota - (int) $sold);
    }
}
