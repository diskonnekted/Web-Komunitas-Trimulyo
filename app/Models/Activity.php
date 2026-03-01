<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'date' => 'datetime',
    ];

    public function getFeaturedImageAttribute()
    {
        if (!empty($this->image)) {
            if (str_starts_with($this->image, 'http')) {
                return $this->image;
            }
            return asset('storage/' . $this->image);
        }
        $first = $this->galleries()->orderBy('id')->value('image');
        if ($first) {
            return str_starts_with($first, 'http') ? $first : asset('storage/' . $first);
        }
        return url('trimulyo.webp');
    }

    public function community()
    {
        return $this->belongsTo(Community::class);
    }

    public function galleries()
    {
        return $this->hasMany(ActivityGallery::class);
    }

    public function registrations()
    {
        return $this->hasMany(ActivityRegistration::class);
    }

    public function news()
    {
        return $this->belongsTo(News::class);
    }
}
