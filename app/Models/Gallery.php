<?php
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
 
class Gallery extends Model
{
    use HasFactory;
    protected $fillable = ['title','image','is_active'];
    protected $casts    = ['is_active' => 'boolean'];
 
    public function getImageUrlAttribute(): string
    {
        if ($this->image && \Storage::disk('public')->exists($this->image)) {
            return asset('storage/' . $this->image);
        }
        return 'https://images.unsplash.com/photo-1501339847302-ac426a4a7cbb?w=600&q=80';
    }
}