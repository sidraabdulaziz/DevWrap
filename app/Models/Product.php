<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;
    protected $fillable = [
        'category_id','title','slug','description','features','price','compare_price',
        'thumbnail','file_path','demo_url','file_size','file_format','license','sales_count',
        'is_active','is_featured','badge',
    ];
    protected function casts(): array {
        return ['price'=>'decimal:2','compare_price'=>'decimal:2','is_active'=>'boolean','is_featured'=>'boolean'];
    }
    public function category() { return $this->belongsTo(Category::class); }
    public function orders() { return $this->hasMany(Order::class); }
    public function reviews() { return $this->hasMany(Review::class); }
    public function approvedReviews() { return $this->hasMany(Review::class)->where('is_approved', true); }
    public function scopeActive($q) { return $q->where('is_active', true); }
    public function scopeFeatured($q) { return $q->where('is_featured', true); }
    public function averageRating(): float { return (float) ($this->approvedReviews()->avg('rating') ?: 0); }
    public function reviewsCount(): int { return $this->approvedReviews()->count(); }
}
