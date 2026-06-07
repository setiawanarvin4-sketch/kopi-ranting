<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Promo extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'description', 'discount_label',
        'image', 'is_active', 'product_id',
        'promo_price', 'discount_percent'
    ];

    protected $casts = ['is_active' => 'boolean'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Hitung harga final setelah diskon
    public function getFinalPriceAttribute(): int
    {
        if (!$this->product) return 0;

        $base = $this->product->price;

        // Prioritas 1: harga promo manual
        if ($this->promo_price) return $this->promo_price;

        // Prioritas 2: persentase diskon
        if ($this->discount_percent) {
            return (int) round($base * (1 - $this->discount_percent / 100));
        }

        // Default: harga normal
        return $base;
    }

    public function getImageUrlAttribute(): string
    {
        if ($this->image && \Storage::disk('public')->exists($this->image)) {
            return asset('storage/' . $this->image);
        }
        return 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?w=600&q=80';
    }
}