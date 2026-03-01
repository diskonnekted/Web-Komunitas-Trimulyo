<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityGallery extends Model
{
    protected $guarded = [];

    public function activity()
    {
        return $this->belongsTo(Activity::class);
    }

    public function getUrlAttribute()
    {
        if (empty($this->image)) {
            return null;
        }
        return str_starts_with($this->image, 'http')
            ? $this->image
            : asset('storage/' . ltrim($this->image, '/'));
    }
}
