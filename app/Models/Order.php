<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'order_number', 'customer_name', 'customer_phone',
        'customer_address', 'distance_km', 'subtotal', 'ongkir',
        'total', 'payment_method', 'delivery_method', 'status',
        'estimated_time', 'notes', 'cancel_reason',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public static function generateOrderNumber(): string
    {
        $date   = now()->format('Ymd');
        $count  = static::whereDate('created_at', today())->count() + 1;
        return 'KR-' . $date . '-' . str_pad($count, 3, '0', STR_PAD_LEFT);
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'pending'    => 'Menunggu Konfirmasi',
            'confirmed'  => 'Dikonfirmasi',
            'processing' => 'Sedang Diproses',
            'delivering' => 'Dalam Pengiriman',
            'done'       => 'Selesai',
            'cancelled'  => 'Dibatalkan',
            default      => $this->status,
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'pending'    => 'bg-amber-100 text-amber-700',
            'confirmed'  => 'bg-blue-100 text-blue-700',
            'processing' => 'bg-purple-100 text-purple-700',
            'delivering' => 'bg-orange-100 text-orange-700',
            'done'       => 'bg-green-100 text-green-700',
            'cancelled'  => 'bg-red-100 text-red-700',
            default      => 'bg-gray-100 text-gray-700',
        };
    }

    public function getStatusIconAttribute(): string
    {
        return match($this->status) {
            'pending'    => '',
            'confirmed'  => '',
            'processing' => '',
            'delivering' => '',
            'done'       => '',
            'cancelled'  => '',
            default      => '',
        };
    }
}