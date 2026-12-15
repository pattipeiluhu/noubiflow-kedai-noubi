<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    public const STATUSES = ['menunggu_pembayaran', 'menunggu_verifikasi', 'diproses', 'dikirim', 'selesai', 'dibatalkan'];
    protected $fillable = ['code', 'po_batch_id', 'delivery_zone_id', 'customer_name', 'phone', 'address', 'subtotal', 'shipping_fee', 'total', 'status', 'payment_proof_path'];

    public function getRouteKeyName() { return 'code'; }
    public function items() { return $this->hasMany(OrderItem::class); }
    public function batch() { return $this->belongsTo(PoBatch::class, 'po_batch_id'); }
    public function zone() { return $this->belongsTo(DeliveryZone::class, 'delivery_zone_id'); }
}
