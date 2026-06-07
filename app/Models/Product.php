<?php
// ═══════════════════════════════════════════════════════════════
// FILE: app/Models/Product.php  — GANTI SELURUH ISI
// ═══════════════════════════════════════════════════════════════
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'category_id', 'price', 'price_ice',
        'stock', 'description', 'image',
        'is_featured', 'is_active',
        'variant_type', 'variant_note',
    ];

    protected $casts = [
        'is_featured'  => 'boolean',
        'is_active'    => 'boolean',
        'price'        => 'integer',
        'price_ice'    => 'integer',
    ];

    // ── Relasi ────────────────────────────────────────────────
    public function category() {
        return $this->belongsTo(Category::class);
    }

    // ── Accessors ─────────────────────────────────────────────

    /** Harga hot/reguler dalam format Rupiah */
    public function getFormattedPriceAttribute(): string {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    /** Harga ice dalam format Rupiah */
    public function getFormattedPriceIceAttribute(): string {
        if (!$this->price_ice) return $this->formatted_price;
        return 'Rp ' . number_format($this->price_ice, 0, ',', '.');
    }

    /** Apakah punya varian ice/hot */
    public function getHasIceHotAttribute(): bool {
        return $this->variant_type === 'ice_hot' && $this->price_ice !== null;
    }

    /** Harga minimum (untuk display "mulai dari") */
    public function getMinPriceAttribute(): int {
        if ($this->has_ice_hot && $this->price_ice) {
            return min($this->price, $this->price_ice);
        }
        return $this->price;
    }

    public function getFormattedMinPriceAttribute(): string {
        return 'Rp ' . number_format($this->min_price, 0, ',', '.');
    }

    /** URL gambar dengan fallback per kategori */
    public function getImageUrlAttribute(): string {
        if ($this->image && \Storage::disk('public')->exists($this->image)) {
            return asset('storage/' . $this->image);
        }
        $fallbacks = [
            'espresso'  => 'https://images.unsplash.com/photo-1510591509098-f4fdc6d0ff04?w=400&q=80',
            'kopsu'     => 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=400&q=80',
            'signature' => 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?w=400&q=80',
            'matcha'    => 'https://images.unsplash.com/photo-1536256263959-770b48d82b0a?w=400&q=80',
            'choco'     => 'https://images.unsplash.com/photo-1542990253-0d0f5be5f0ed?w=400&q=80',
            'tea'       => 'https://images.unsplash.com/photo-1544787219-7f47ccb76574?w=400&q=80',
            'food'      => 'https://images.unsplash.com/photo-1484723091739-30a097e8f929?w=400&q=80',
            'snack'     => 'https://images.unsplash.com/photo-1558961363-fa8fdf82db35?w=400&q=80',
        ];
        $slug = optional($this->category)->slug ?? '';
        return $fallbacks[$slug] ?? 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=400&q=80';
    }
}