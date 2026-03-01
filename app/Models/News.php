<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class News extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'published_at' => 'datetime',
        'is_published' => 'boolean',
    ];

    public function community()
    {
        return $this->belongsTo(Community::class);
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }

    // Auto-generate slug if not provided
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($news) {
            if (empty($news->slug)) {
                $news->slug = Str::slug($news->title);
            }
            if (empty($news->excerpt)) {
                $news->excerpt = Str::limit(strip_tags($news->content), 150);
            }
            if (empty($news->published_at)) {
                $news->published_at = now();
            }
        });
    }
}
