<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Page extends Model
{
    protected $fillable = [
        'title', 'slug', 'content', 'meta_title', 'meta_description',
        'is_published', 'show_in_footer', 'show_in_nav', 'sort_order',
    ];
    protected function casts(): array {
        return [
            'is_published' => 'boolean',
            'show_in_footer' => 'boolean',
            'show_in_nav' => 'boolean',
        ];
    }
    protected static function booted(): void {
        static::saving(function (Page $page) {
            if (empty($page->slug)) {
                $page->slug = Str::slug($page->title);
            }
        });
    }
    public function scopePublished($q) { return $q->where('is_published', true); }
}
